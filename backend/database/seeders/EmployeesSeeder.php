<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Three thousand invented employees with the same shape as the MySQL sample
 * database: departments, titles that change with the years, and a salary for
 * every year of work. The names are lists put together by chance, and the
 * random numbers start from a fixed seed, so every run gives the same people.
 * It does nothing when there are employees already.
 * career: A new salary every year, and from time to time the next title of the department with a bigger
 * raise.
 */
class EmployeesSeeder extends Seeder
{
    private const PEOPLE = 3000;

    private const TODAY = '2026-01-01';

    private const DEPARTMENTS = [
        'd001' => ['Marketing', ['Assistant', 'Marketing Specialist', 'Senior Marketing Specialist', 'Marketing Lead'], 42000],
        'd002' => ['Finance', ['Assistant', 'Accountant', 'Senior Accountant', 'Finance Lead'], 46000],
        'd003' => ['Human Resources', ['Assistant', 'Recruiter', 'Senior Recruiter', 'HR Lead'], 40000],
        'd004' => ['Production', ['Operator', 'Technician', 'Senior Technician', 'Shift Lead'], 38000],
        'd005' => ['Development', ['Junior Engineer', 'Engineer', 'Senior Engineer', 'Technique Leader'], 52000],
        'd006' => ['Quality Management', ['Tester', 'Quality Engineer', 'Senior Quality Engineer', 'Quality Lead'], 44000],
        'd007' => ['Sales', ['Sales Assistant', 'Sales Representative', 'Senior Sales Representative', 'Sales Lead'], 45000],
        'd008' => ['Research', ['Research Assistant', 'Researcher', 'Senior Researcher', 'Research Lead'], 50000],
        'd009' => ['Customer Service', ['Assistant', 'Consultant', 'Senior Consultant', 'Service Lead'], 36000],
    ];

    private const FIRST = [
        'F' => ['Alicja', 'Ada', 'Beatrix', 'Clara', 'Daria', 'Edith', 'Elena', 'Felicja', 'Greta', 'Hanna', 'Ida', 'Iris', 'Jagoda', 'Klara', 'Leonie', 'Lidia', 'Mabel', 'Matylda', 'Nadia', 'Nora', 'Olga', 'Petra', 'Renata', 'Rosa', 'Sabina', 'Stella', 'Tamara', 'Ursula', 'Vera', 'Wanda', 'Yvonne', 'Zofia'],
        'M' => ['Adrian', 'Albert', 'Boris', 'Cezary', 'Conrad', 'Dorian', 'Edgar', 'Emil', 'Felix', 'Gustaw', 'Henry', 'Hugo', 'Igor', 'Ivan', 'Jasper', 'Julian', 'Konrad', 'Leon', 'Ludwik', 'Marek', 'Milan', 'Nestor', 'Oskar', 'Otto', 'Patryk', 'Roman', 'Ruben', 'Stefan', 'Tobias', 'Viktor', 'Walter', 'Zygmunt'],
    ];

    private const LAST = [
        ['Alder', 'Ash', 'Birch', 'Brook', 'Cedar', 'Clay', 'Crane', 'Elm', 'Fern', 'Finch', 'Flint', 'Frost', 'Glen', 'Hazel', 'Heath', 'Lark', 'Linden', 'Maple', 'Marsh', 'Moss', 'Oak', 'Pine', 'Raven', 'Reed', 'Ridge', 'Rowan', 'Sparrow', 'Stone', 'Swift', 'Thorn', 'Vale', 'Willow'],
        ['berg', 'by', 'dale', 'field', 'ford', 'gate', 'ham', 'hurst', 'ley', 'man', 'mere', 'more', 'ski', 'son', 'ton', 'well', 'wick', 'worth'],
    ];

    public function run(): void
    {
        if (Employee::query()->exists()) {
            return;
        }

        mt_srand(20261225);
        DB::transaction(function () {
            DB::table('departments')->insert(collect(self::DEPARTMENTS)
                ->map(fn (array $department, string $number) => ['dept_no' => $number, 'dept_name' => $department[0]])->values()->all());

            foreach (array_chunk(range(10001, 10000 + self::PEOPLE), 250) as $numbers) {
                $rows = ['employees' => [], 'dept_emp' => [], 'titles' => [], 'salaries' => []];
                foreach ($numbers as $number) {
                    foreach ($this->person($number) as $table => $made) {
                        array_push($rows[$table], ...$made);
                    }
                }
                foreach ($rows as $table => $made) {
                    foreach (array_chunk($made, 1000) as $part) {
                        DB::table($table)->insert($part);
                    }
                }
            }
        });
    }

    private function person(int $number): array
    {
        $gender = $this->pick(['F', 'M']);
        $hired = Carbon::parse('2004-01-01')->addDays(mt_rand(0, 7900));
        $left = mt_rand(1, 100) <= 22 ? $hired->copy()->addDays(mt_rand(200, 4000)) : null;
        if ($left?->gte(self::TODAY)) {
            $left = null;
        }
        $end = $left?->toDateString() ?? Employee::STILL;
        $lastDay = $left ?? Carbon::parse(self::TODAY);

        $department = $this->pick(array_keys(self::DEPARTMENTS));
        $moved = mt_rand(1, 100) <= 12 ? $hired->copy()->addDays(mt_rand(400, 2500)) : null;
        $departments = [[$department, $hired->toDateString(), $end]];
        if ($moved?->lt($lastDay)) {
            $first = $this->pick(array_values(array_diff(array_keys(self::DEPARTMENTS), [$department])));
            $departments = [[$first, $hired->toDateString(), $moved->toDateString()], [$department, $moved->toDateString(), $end]];
        }

        return [
            'employees' => [[
                'emp_no' => $number,
                'birth_date' => $hired->copy()->subYears(mt_rand(21, 45))->subDays(mt_rand(0, 364))->toDateString(),
                'first_name' => $this->pick(self::FIRST[$gender]),
                'last_name' => $this->pick(self::LAST[0]).$this->pick(self::LAST[1]),
                'gender' => $gender,
                'hire_date' => $hired->toDateString(),
            ]],
            'dept_emp' => array_map(fn (array $row) => [
                'emp_no' => $number, 'dept_no' => $row[0], 'from_date' => $row[1], 'to_date' => $row[2],
            ], $departments),
            ...$this->career($number, $department, $hired, $lastDay, $end),
        ];
    }

    private function career(int $number, string $department, Carbon $from, Carbon $lastDay, string $end): array
    {
        [, $names, $base] = self::DEPARTMENTS[$department];
        $step = mt_rand(0, 1);
        $salary = (int) round($base * (0.9 + $step * 0.15 + mt_rand(0, 200) / 1000));
        $salaries = $titles = [];
        $titleFrom = $from->toDateString();

        for ($day = $from->copy(); ; $day = $next) {
            $next = $day->copy()->addYear();
            $last = $next->gte($lastDay);
            $salaries[] = ['emp_no' => $number, 'salary' => $salary, 'from_date' => $day->toDateString(), 'to_date' => $last ? $end : $next->toDateString()];
            if ($last) {
                break;
            }
            $raise = mt_rand(5, 45) / 1000;
            if ($step < count($names) - 1 && mt_rand(1, 100) <= 16) {
                $titles[] = ['emp_no' => $number, 'title' => $names[$step], 'from_date' => $titleFrom, 'to_date' => $next->toDateString()];
                $titleFrom = $next->toDateString();
                $step++;
                $raise += 0.09;
            }
            $salary = (int) round($salary * (1 + $raise));
        }
        $titles[] = ['emp_no' => $number, 'title' => $names[$step], 'from_date' => $titleFrom, 'to_date' => $end];

        return ['titles' => $titles, 'salaries' => $salaries];
    }

    private function pick(array $values): string
    {
        return $values[mt_rand(0, count($values) - 1)];
    }
}
