<?php

namespace Tests\Feature;

use App\Models\Employee;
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
        $this->get('/')->assertOk()->assertSee('Welcome to the Employee Management System');
        $this->get('/employees')->assertOk()->assertSee('Number of employees: 3000')->assertSee($employee->last_name);
        $this->get('/employees/'.$employee->emp_no)->assertOk()->assertSee('Salary history')->assertSee('<svg class="salary-chart"', false);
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
        $this->assertSame($count(['status' => 'current']), $count(['salary_min' => 0]));
        $this->assertSame($count(['salary_min' => 0]), $count(['salary_max' => 69999]) + $count(['salary_min' => 70000]));
        $this->assertSame($count(['status' => 'current']), collect(range(1, 9))->sum(fn (int $number) => $count(['department' => 'd00'.$number])));
    }

    public function test_a_wrong_filter_is_explained_on_the_page(): void
    {
        $this->get('/employees/export/pdf/check');
        $this->followingRedirects()->get('/employees?department=nope&salary_min=-5')
            ->assertOk()->assertSee('This department does not exist.')->assertSee('0 or more');
    }

    public function test_somebody_who_left_shows_the_last_known_values(): void
    {
        $former = Employee::whereDoesntHave('deptEmps', fn ($query) => $query->where('to_date', Employee::STILL))->firstOrFail();

        $this->assertNotNull($former->department_name);
        $this->assertNotNull($former->title_name);
        $this->get('/employees/'.$former->emp_no)->assertOk()
            ->assertSeeInOrder(['Status:', 'Former', $former->department_name, $former->title_name, 'until '.$former->last_salary->to_date]);
    }

    public function test_the_csv_file_holds_the_chosen_rows(): void
    {
        $rows = fn (string $query) => substr_count($this->get('/employees/export/csv?'.$query)->assertOk()->streamedContent(), "\n") - 1;

        $this->assertSame(3000, $rows(''));
        $this->assertSame(2, $rows('selected_ids[]=10001&selected_ids[]=10002'));
        $this->assertSame(2999, $rows('all_selected=1&deselected_ids[]=10001'));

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
