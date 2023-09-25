<?php

namespace App\Http\Controllers;

use App\Models\CategoryExpense;
use App\Models\CategoryIncome;
use App\Models\DetailExpense;
use App\Models\DetailIncome;
use App\Models\Expense;
use App\Models\Income;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use stdClass;

class TrackerController extends Controller
{

    function formatDate(){}

    public function index()
    {
        $user_id = Auth::id();
        $current_year = Carbon::now()->format('Y');
        $five_years_previously = $current_year - 5;

        // EXPENSES SECTION
        // Varible for expense
        // $date_expense_filtered = [];
        $date_expense_filtered = new stdClass;
        $date_expense_filtered->day = [];
        $date_expense_filtered->month = [];
        $date_expense_filtered->year = [];
        $category_expense_filtered = [];

        $expenses = DB::table('expenses AS e')
            ->join('users AS u', 'e.user_id', 'u.id')
            ->join('detail_expenses AS de', 'e.id', 'de.expense_id')
            ->join('category_expenses AS ce', 'de.category_id', 'ce.id')
            ->where('u.id', $user_id)
            ->where(DB::raw('YEAR(de.date_expense)'), '>', $five_years_previously)
            ->select(
                'e.*',
                'u.*',
                'de.id AS detail_id',
                'de.name AS name_expenses',
                'de.description AS description',
                'de.sub_total AS sub_total',
                'de.date_expense AS date_expense',
                'ce.id AS category_id',
                'ce.name AS category_name'
            )
            ->orderBy('de.date_expense', 'DESC')
            ->get();

        $category_expenses = CategoryExpense::orderBy('name', 'ASC')->get();

        // change date_expense format
        foreach ($expenses as $item) {
            $date = new Carbon($item->date_expense);
            $item->date_expense = $date->format('d-M-Y');

            foreach ($category_expenses as $value) {
                if ($value->id == $item->category_id) {
                    if (!in_array($value, $category_expense_filtered)) {
                        array_push($category_expense_filtered, $value);
                    }
                }
            }
        }


        $date_expense = DetailExpense::orderBy('date_expense', 'DESC')
            ->select('date_expense')
            ->get();

        foreach ($date_expense as $item) {
            $date = new Carbon($item->date_expense);
            $item->date_expense = $date->format('d-M-Y');
            $item->day = $date->format('d');
            $item->month = $date->format('M');
            $item->year = $date->format('Y');

            foreach ($expenses as $expense) {
                $temp_date = new Carbon($expense->date_expense);
                if ($expense->date_expense == $item->date_expense) {
                    // if (!in_array($item->date_expense, $date_expense_filtered)) {
                    //     array_push($date_expense_filtered, $item->date_expense);
                    // }

                    if ($item->day == $temp_date->format('d')) {
                        if (!in_array($item->day, $date_expense_filtered->day)) {
                            array_push($date_expense_filtered->day, $item->day);
                        }
                    }
                    if ($item->month == $temp_date->format('M')) {
                        if (!in_array($item->month, $date_expense_filtered->month)) {
                            array_push($date_expense_filtered->month, $item->month);
                        }
                    }
                    if ($item->year == $temp_date->format('Y')) {
                        if (!in_array($item->year, $date_expense_filtered->year)) {
                            array_push($date_expense_filtered->year, $item->year);
                        }
                    }
                }
            }
        }

        // INCOMES SECTION
        // Varible for income
        $date_income_filtered = new stdClass;
        $date_income_filtered->day = [];
        $date_income_filtered->month = [];
        $date_income_filtered->year = [];
        $category_income_filtered = [];

        $incomes = DB::table('incomes AS i')
            ->join('users AS u', 'i.user_id', 'u.id')
            ->join('detail_incomes AS di', 'i.id', 'di.income_id')
            ->join('category_incomes AS ci', 'di.category_id', 'ci.id')
            ->where('u.id', $user_id)
            ->where(DB::raw('YEAR(di.date_income)'), '>', $five_years_previously)
            ->select(
                'i.*',
                'u.*',
                'di.id AS detail_id',
                'di.name AS name_incomes',
                'di.description AS description',
                'di.sub_total AS sub_total',
                'di.date_income AS date_income',
                'ci.id AS category_id',
                'ci.name AS category_name'
            )
            ->orderBy('di.date_income', 'DESC')
            ->get();


        $category_incomes = CategoryIncome::orderBy('name', 'ASC')->get();

        foreach ($incomes as $item) {
            $date = new Carbon($item->date_income);
            $item->date_income = $date->format('d-M-Y');

            foreach ($category_incomes as $value) {
                if ($value->id == $item->category_id) {
                    if (!in_array($value, $category_income_filtered)) {
                        array_push($category_income_filtered, $value);
                    }
                }
            }
        }


        $date_income = DetailIncome::orderBy('date_income', 'DESC')
            ->select('date_income')
            ->get();

        foreach ($date_income as $item) {
            $date = new Carbon($item->date_income);
            $item->date_income = $date->format('d-M-Y');
            $item->day = $date->format('d');
            $item->month = $date->format('M');
            $item->year = $date->format('Y');

            foreach ($incomes as $income) {
                $temp_date = new Carbon($income->date_income);
                if ($income->date_income == $item->date_income) {
                    if ($item->day == $temp_date->format('d')) {
                        if (!in_array($item->day, $date_income_filtered->day)) {
                            array_push($date_income_filtered->day, $item->day);
                        }
                    }
                    if ($item->month == $temp_date->format('M')) {
                        if (!in_array($item->month, $date_income_filtered->month)) {
                            array_push($date_income_filtered->month, $item->month);
                        }
                    }
                    if ($item->year == $temp_date->format('Y')) {
                        if (!in_array($item->year, $date_income_filtered->year)) {
                            array_push($date_income_filtered->year, $item->year);
                        }
                    }
                }
            }
        }


        // PROFIT SECTION
        $expense_data = Expense::where('date_expense', 'LIKE', '%' . $current_year . '%')->where('user_id', $user_id)->get();
        $income_data = Income::where('date_income', 'LIKE', '%' . $current_year . '%')->where('user_id', $user_id)->get();
        $total_expense = null;
        $total_income = null;

        foreach ($expense_data as $value) {
            $total_expense = $total_expense + $value->total;
        }
        foreach ($income_data as $value) {
            $total_income = $total_income + $value->total;
        }
        $profit = $total_income - $total_expense;

        // CHART DATA SECTION
        // Variable for chart
        $result_income = [
            (object) ['x' => 'Jan', 'y' => 0],
            (object) ['x' => 'Feb', 'y' => 0],
            (object) ['x' => 'Mar', 'y' => 0],
            (object) ['x' => 'Apr', 'y' => 0],
            (object) ['x' => 'May', 'y' => 0],
            (object) ['x' => 'Jun', 'y' => 0],
            (object) ['x' => 'Jul', 'y' => 0],
            (object) ['x' => 'Aug', 'y' => 0],
            (object) ['x' => 'Sep', 'y' => 0],
            (object) ['x' => 'Oct', 'y' => 0],
            (object) ['x' => 'Nov', 'y' => 0],
            (object) ['x' => 'Dec', 'y' => 0],
        ];
        $result_expense = [
            (object) ['x' => 'Jan', 'y' => 0],
            (object) ['x' => 'Feb', 'y' => 0],
            (object) ['x' => 'Mar', 'y' => 0],
            (object) ['x' => 'Apr', 'y' => 0],
            (object) ['x' => 'May', 'y' => 0],
            (object) ['x' => 'Jun', 'y' => 0],
            (object) ['x' => 'Jul', 'y' => 0],
            (object) ['x' => 'Aug', 'y' => 0],
            (object) ['x' => 'Sep', 'y' => 0],
            (object) ['x' => 'Oct', 'y' => 0],
            (object) ['x' => 'Nov', 'y' => 0],
            (object) ['x' => 'Dec', 'y' => 0],
        ];

        foreach ($expense_data as $value) {
            $expense_chart = new stdClass;
            $date = new Carbon($value->date_expense);
            $value->date_expense = $date->format('M');
            switch ($value->date_expense) {
                case 'Jan':
                    $expense_chart->x = 'Jan';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 0, $expense_chart);
                    break;
                case 'Feb':
                    $expense_chart->x = 'Feb';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 1, $expense_chart);
                    break;
                case 'Mar':
                    $expense_chart->x = 'Mar';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 2, $expense_chart);
                    break;
                case 'Apr':
                    $expense_chart->x = 'Apr';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 3, $expense_chart);
                    break;
                case 'May':
                    $expense_chart->x = 'May';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 4, $expense_chart);
                    break;
                case 'Jun':
                    $expense_chart->x = 'Jun';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 5, $expense_chart);
                    break;
                case 'Jul':
                    $expense_chart->x = 'Jul';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 6, $expense_chart);
                    break;
                case 'Aug':
                    $expense_chart->x = 'Aug';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 7, $expense_chart);
                    break;
                case 'Sep':
                    $expense_chart->x = 'Sep';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 8, $expense_chart);
                    break;
                case 'Oct':
                    $expense_chart->x = 'Oct';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 9, $expense_chart);
                    break;
                case 'Nov':
                    $expense_chart->x = 'Nov';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 10, $expense_chart);
                    break;
                case 'Dec':
                    $expense_chart->x = 'Dec';
                    $expense_chart->y = $value->total;
                    data_set($result_expense, 11, $expense_chart);
                    break;
                default:
                    break;
            }
        }

        foreach ($income_data as $value) {
            $income_chart = new stdClass;
            $date = new Carbon($value->date_income);
            $value->date_income = $date->format('M');
            switch ($value->date_income) {
                case 'Jan':
                    $income_chart->x = 'Jan';
                    $income_chart->y = $value->total;
                    data_set($result_income, 0, $income_chart);
                    break;
                case 'Feb':
                    $income_chart->x = 'Feb';
                    $income_chart->y = $value->total;
                    data_set($result_income, 1, $income_chart);
                    break;
                case 'Mar':
                    $income_chart->x = 'Mar';
                    $income_chart->y = $value->total;
                    data_set($result_income, 2, $income_chart);
                    break;
                case 'Apr':
                    $income_chart->x = 'Apr';
                    $income_chart->y = $value->total;
                    data_set($result_income, 3, $income_chart);
                    break;
                case 'May':
                    $income_chart->x = 'May';
                    $income_chart->y = $value->total;
                    data_set($result_income, 4, $income_chart);
                    break;
                case 'Jun':
                    $income_chart->x = 'Jun';
                    $income_chart->y = $value->total;
                    data_set($result_income, 5, $income_chart);
                    break;
                case 'Jul':
                    $income_chart->x = 'Jul';
                    $income_chart->y = $value->total;
                    data_set($result_income, 6, $income_chart);
                    break;
                case 'Aug':
                    $income_chart->x = 'Aug';
                    $income_chart->y = $value->total;
                    data_set($result_income, 7, $income_chart);
                    break;
                case 'Sep':
                    $income_chart->x = 'Sep';
                    $income_chart->y = $value->total;
                    data_set($result_income, 8, $income_chart);
                    break;
                case 'Oct':
                    $income_chart->x = 'Oct';
                    $income_chart->y = $value->total;
                    data_set($result_income, 9, $income_chart);
                    break;
                case 'Nov':
                    $income_chart->x = 'Nov';
                    $income_chart->y = $value->total;
                    data_set($result_income, 10, $income_chart);
                    break;
                case 'Dec':
                    $income_chart->x = 'Dec';
                    $income_chart->y = $value->total;
                    data_set($result_income, 11, $income_chart);
                    break;
                default:
                    break;
            }
        }

        // ========================================== //
        // return $date_expense_filtered;
        return Inertia::render('Dashboard', compact(
            'expenses',
            'category_expense_filtered',
            'date_expense',
            'date_expense_filtered',
            'incomes',
            'category_income_filtered',
            'date_income',
            'date_income_filtered',
            'total_income',
            'total_expense',
            'profit',
            'result_income',
            'result_expense',
        ));
    }

    // EXPENSES SECTION
    public function createExpense()
    {
        $user_id = Auth::id();
        $categories = CategoryExpense::orderBy('name', 'ASC')->get();

        return Inertia::render('Tracker/Expense/Create', compact('user_id', 'categories'));
    }

    public function editExpense($id)
    {
        $user_id = Auth::id();
        $categories = CategoryExpense::orderBy('name', 'ASC')->get();

        return Inertia::render('Tracker/Expense/Edit', compact('user_id', 'id', 'categories'));
    }

    public function showExpense($id)
    {
        return Inertia::render('Tracker/Expense/Detail', compact('id'));
    }

    // INCOMES SECTION
    public function createIncome()
    {
        $user_id = Auth::id();
        $categories = CategoryIncome::orderBy('name', 'ASC')->get();

        return Inertia::render('Tracker/Income/Create', compact('user_id', 'categories'));
    }

    public function editIncome($id)
    {
        $categories = CategoryIncome::orderBy('name', 'ASC')->get();

        return Inertia::render('Tracker/Income/Edit', compact('id', 'categories'));
    }

    public function showIncome($id)
    {
        return Inertia::render('Tracker/Income/Detail', compact('id'));
    }
}
