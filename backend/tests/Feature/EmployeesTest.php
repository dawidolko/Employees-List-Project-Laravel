<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Support\Directory;
use App\Support\Scale;
use App\Support\Timeline;
use Database\Seeders\EmployeesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** The list with its filters, the page of an employee and the exports, on the made-up employees. */
class EmployeesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EmployeesSeeder::class);
    }

    public function test_the_pages_open(): void
    {
        $employee = Employee::first();
        foreach (['/', '/employees'] as $page) {
            $this->get($page)->assertOk()->assertSee('3,000 people')
                ->assertSee(Employee::orderBy('last_name')->orderBy('first_name')->first()->last_name);
        }
        $this->get('/employees/'.$employee->emp_no)->assertOk()->assertSee($employee->full_name)->assertSee('Pay history')
            ->assertSee('class="pay-line"', false);
        $this->get('/employees/1')->assertNotFound();
        $this->get('/employees/abc')->assertNotFound();
    }

    public function test_shared_links_show_a_picture_that_exists(): void
    {
        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('og-image.jpg')), 0, 2));

        foreach (['/', '/employees'] as $page) {
            $this->get($page)->assertOk()
                ->assertSee('<meta property="og:image" content="'.asset('og-image.jpg').'">', false)
                ->assertSee('<meta property="og:url" content="'.url($page).'">', false);
        }
    }

    public function test_the_filters_agree_with_each_other(): void
    {
        $count = fn (array $filters) => $this->getJson('/employees/export/pdf/check?'.http_build_query($filters))->json('count');

        $this->assertSame(3000, $count(['status' => 'current']) + $count(['status' => 'former']));
        $this->assertSame(3000, $count(['gender' => 'F']) + $count(['gender' => 'M']));
        $this->assertSame(3000, $count(['salary_min' => 0]));
        $this->assertSame($count(['salary_min' => 0]), $count(['salary_max' => 69999]) + $count(['salary_min' => 70000]));
        foreach (['current', 'former'] as $status) {
            $this->assertSame($count(['status' => $status]), collect(range(1, 9))->sum(fn (int $number) => $count(['status' => $status, 'department' => 'd00'.$number])));
        }
    }

    public function test_every_choice_of_a_filter_says_how_many_people_it_leaves(): void
    {
        $directory = app(Directory::class);
        $filters = ['status' => 'former', 'department' => 'd005', 'salary_min' => 60000];
        $facets = $directory->facets($filters);

        foreach (['status' => ['current', 'former'], 'department' => ['d001', 'd005'], 'gender' => ['F', 'M']] as $name => $choices) {
            foreach ($choices as $choice) {
                $this->assertSame($directory->count([$name => $choice] + $filters), $facets[$name][$choice] ?? 0, $name.' '.$choice);
            }
        }
        $this->assertSame($directory->count(['status' => 'former', 'department' => 'd005']), array_sum($facets['pay']));
        $this->get('/employees?'.http_build_query($filters))->assertOk()->assertSee(number_format($directory->count($filters)).' people')
            ->assertSee('Paid 60,000 or more')->assertSee('Clear all');
    }

    public function test_the_search_finds_a_name_in_any_order_and_a_number(): void
    {
        $directory = app(Directory::class);
        $employee = Employee::find(10003);

        foreach ([$employee->full_name, $employee->last_name.' '.strtolower($employee->first_name), '10003'] as $words) {
            $this->assertTrue($directory->people(['q' => $words])->whereKey(10003)->exists(), $words);
        }
        $this->assertSame(0, $directory->count(['q' => '%']));
        $this->assertSame(0, $directory->count(['q' => "'"]));
        $this->get('/employees?q=nobodyhere&status=former')->assertOk()->assertSee('Nobody matches all of these filters')
            ->assertSee('Without the search for');
    }

    public function test_the_list_is_sorted_and_the_pages_keep_the_filters(): void
    {
        $directory = app(Directory::class);
        $pay = $directory->sorted(['status' => 'current'], 'salary', 'desc')->limit(200)->get()->map(fn ($employee) => $employee->last_salary->salary)->all();
        $ordered = $pay;
        rsort($ordered);
        $this->assertSame($ordered, $pay);

        foreach (Directory::SORTS as $sort) {
            $this->assertSame(3000, $directory->sorted([], $sort)->pluck('emp_no')->unique()->count(), $sort);
        }
        $this->get('/employees?status=former&sort=hired&dir=desc&page=2')->assertOk()
            ->assertSee('status=former&amp;sort=hired&amp;dir=desc&amp;page=3', false)->assertSee('26 to 50 of');
        $this->get('/employees?sort=nonsense&dir=sideways')->assertOk();
    }

    public function test_the_departments_are_counted_from_the_data(): void
    {
        $departments = app(Directory::class)->departments();

        $this->assertCount(9, $departments);
        $this->assertSame(app(Directory::class)->count(['status' => 'current']), $departments->sum('people'));
        foreach ($departments as $department) {
            $pay = $department['pay'];
            $this->assertSame(collect($pay)->sort()->values()->all(), array_values($pay));
            $this->assertSame($department['people'], end($department['years']));
        }
        $this->get('/departments')->assertOk()->assertSee($departments[0]['name'])->assertSee(number_format($departments[0]['pay']['middle']));
    }

    public function test_the_career_puts_a_position_and_a_raise_beside_every_pay(): void
    {
        $employee = Employee::with(['salaries', 'titles', 'deptEmps.department'])->get()->first(fn ($employee) => $employee->titles->count() === 3);
        $career = $employee->career();

        $this->assertCount($employee->salaries->count(), $career);
        $this->assertCount(2, $career->where('promoted', true));
        $this->assertNull($career->first()['change']);
        $this->assertSame($employee->title_name, $career->last()['title']);
    }

    public function test_the_axes_use_round_numbers_and_stay_inside(): void
    {
        $scale = new Scale(43210, 78901);
        $this->assertSame([40000, 50000, 60000, 70000, 80000], $scale->ticks());
        $this->assertSame(50.0, $scale->at(60000));
        $this->assertGreaterThan((new Scale(5, 5))->low, (new Scale(5, 5))->high);

        $line = new Timeline(2004, 2026);
        $this->assertSame([0.0, 100.0, 100.0, 0.0], [$line->at('2004-01-01'), $line->at('2026-01-01'), $line->at(Employee::STILL), $line->at('1990-01-01')]);
        $this->assertSame([2005, 2010, 2015, 2020, 2025], $line->ticks());
    }

    public function test_a_wrong_filter_is_explained_on_the_page(): void
    {
        $this->get('/employees?status=former&department=nope')->assertOk()->assertSee('This department does not exist.')->assertSee('478 people');
        $this->get('/employees?salary_min=90000&salary_max=100')->assertOk()->assertSee('lower than the lowest');
        $this->get('/employees?q[]=a&status[]=former')->assertOk();
        $this->followingRedirects()->get('/employees?department=nope&salary_min=-5')
            ->assertOk()->assertSee('This department does not exist.')->assertSee('0 or more');
    }

    public function test_somebody_who_left_shows_the_last_known_values(): void
    {
        $former = Employee::whereDoesntHave('deptEmps', fn ($query) => $query->where('to_date', Employee::STILL))->firstOrFail();

        $this->assertNotNull($former->department_name);
        $this->assertNotNull($former->title_name);
        $this->get('/employees/'.$former->emp_no)->assertOk()
            ->assertSeeInOrder([$former->title_name.', '.$former->department_name, 'left on '.Timeline::day($former->left_on), 'Last pay', number_format($former->last_salary->salary), 'Left']);
    }

    public function test_the_csv_file_holds_the_chosen_rows(): void
    {
        $rows = fn (string $query) => substr_count($this->get('/employees/export/csv?'.$query)->assertOk()->streamedContent(), "\n") - 1;

        $this->assertSame(3000, $rows(''));
        $this->assertSame(2, $rows('selected_ids[]=10001&selected_ids[]=10002'));
        $this->assertSame(2, $rows('selected_ids=10001,10002'));
        $this->assertSame(2999, $rows('all_selected=1&deselected_ids[]=10001'));
        $this->assertSame(2998, $rows('all_selected=1&deselected_ids=10001,10002'));

        $employee = Employee::find(10001);
        $this->assertStringContainsString($employee->last_name, $this->get('/employees/export/csv?selected_ids[]=10001')->streamedContent());
    }

    public function test_the_pdf_files_open_and_a_long_list_is_refused(): void
    {
        config(['demo.pdf_rows' => 10]);

        $this->assertStringStartsWith('%PDF', $this->get('/employees/export/pdf?selected_ids[]=10001')->assertOk()->getContent());
        $this->assertStringStartsWith('%PDF', $this->get('/employees/10001/export/pdf')->assertOk()->getContent());
        $this->getJson('/employees/export/pdf/check')->assertStatus(422)->assertJsonPath('count', 3000);
        $this->getJson('/employees/export/pdf/check?salary_min=9999999')->assertStatus(422)->assertJsonPath('count', 0);
        $this->get('/employees/export/pdf?status=former')->assertRedirect('/employees?status=former');
        $this->followingRedirects()->get('/employees/export/pdf')->assertSee('A PDF can hold up to 10 employees');
    }

    public function test_exports_are_limited_per_minute(): void
    {
        config(['demo.exports_per_minute' => 1]);

        $this->get('/employees/export/csv?selected_ids[]=10001')->assertOk();
        $this->get('/employees/export/csv?selected_ids[]=10001')->assertRedirect('/employees');
        $this->get('/employees')->assertOk();
    }

    public function test_the_seeder_gives_the_same_people_and_fits_the_columns(): void
    {
        $names = Employee::orderBy('emp_no')->limit(50)->pluck('last_name')->all();
        Employee::query()->delete();
        DB::table('departments')->delete();
        $this->seed(EmployeesSeeder::class);

        $this->assertSame($names, Employee::orderBy('emp_no')->limit(50)->pluck('last_name')->all());
        $this->assertLessThanOrEqual(16, Employee::pluck('last_name')->map(fn ($name) => mb_strlen($name))->max());
        $this->seed(EmployeesSeeder::class);
        $this->assertSame(3000, Employee::count());
    }
}
