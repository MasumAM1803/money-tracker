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

    public function formatDate($datas)
    {
        foreach ($datas as $data) {
            $date = new Carbon($data->date);
            $data->date = $date->format('d-M-Y');
        }

        return $datas;
    }

    public function separatedDate($dates)
    {
        $date_filtered = new stdClass;
        $date_filtered->day = [];
        $date_filtered->month = [];
        $date_filtered->year = [];

        foreach ($dates as $date) {
            $newDate = new Carbon($date->date);
            $date->date = $newDate->format('d-M-Y');
            $date->day = $newDate->format('d');
            $date->month = $newDate->format('M');
            $date->year = $newDate->format('Y');
        }

        return $date_filtered;
    }

    public function totalPrice($datas)
    {
        $total = null;

        foreach ($datas as $value) {
            $total = $total + $value->total;
        }

        return $total;
    }

    public function getDateFilter($dates, $datas)
    {
        $date_filtered = new stdClass;
        $date_filtered->day = [];
        $date_filtered->month = [];
        $date_filtered->year = [];

        foreach ($dates as $date) {
            $newDate = new Carbon($date->date);
            $date->date = $newDate->format('d-M-Y');
            $date->day = $newDate->format('d');
            $date->month = $newDate->format('M');
            $date->year = $newDate->format('Y');

            foreach ($datas as $data) {
                $temp_date = new Carbon($data->date);
                if ($data->date == $date->date) {

                    if ($date->day == $temp_date->format('d')) {
                        if (!in_array($date->day, $date_filtered->day)) {
                            array_push($date_filtered->day, $date->day);
                        }
                    }
                    if ($date->month == $temp_date->format('M')) {
                        if (!in_array($date->month, $date_filtered->month)) {
                            array_push($date_filtered->month, $date->month);
                        }
                    }
                    if ($date->year == $temp_date->format('Y')) {
                        if (!in_array($date->year, $date_filtered->year)) {
                            array_push($date_filtered->year, $date->year);
                        }
                    }
                }
            }
        }

        return $date_filtered;
    }

    public function getCategoryFilter($categories, $datas)
    {
        $category_filtered = [];

        foreach ($datas as $data) {
            foreach ($categories as $category) {
                if ($category->id == $data->category_id) {
                    if (!in_array($category, $category_filtered)) {
                        array_push($category_filtered, $category);
                    }
                }
            }
        }

        return $category_filtered;
    }

    public function getDateChart($datas)
    {
        $chart_result = [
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

        foreach ($datas as $data) {
            $chart_data = new stdClass;
            $date = new Carbon($data->date);
            $data->date = $date->format('M');
            switch ($data->date) {
                case 'Jan':
                    $chart_data->x = 'Jan';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 0, $chart_data);
                    break;
                case 'Feb':
                    $chart_data->x = 'Feb';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 1, $chart_data);
                    break;
                case 'Mar':
                    $chart_data->x = 'Mar';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 2, $chart_data);
                    break;
                case 'Apr':
                    $chart_data->x = 'Apr';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 3, $chart_data);
                    break;
                case 'May':
                    $chart_data->x = 'May';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 4, $chart_data);
                    break;
                case 'Jun':
                    $chart_data->x = 'Jun';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 5, $chart_data);
                    break;
                case 'Jul':
                    $chart_data->x = 'Jul';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 6, $chart_data);
                    break;
                case 'Aug':
                    $chart_data->x = 'Aug';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 7, $chart_data);
                    break;
                case 'Sep':
                    $chart_data->x = 'Sep';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 8, $chart_data);
                    break;
                case 'Oct':
                    $chart_data->x = 'Oct';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 9, $chart_data);
                    break;
                case 'Nov':
                    $chart_data->x = 'Nov';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 10, $chart_data);
                    break;
                case 'Dec':
                    $chart_data->x = 'Dec';
                    $chart_data->y = $data->total;
                    data_set($chart_result, 11, $chart_data);
                    break;
                default:
                    break;
            }
        }

        return $chart_result;
    }

    public function index()
    {
        $user_id = Auth::id();
        $current_year = Carbon::now()->format('Y');
        $five_years_previously = $current_year - 5;

        // EXPENSES SECTION
        $expenses = DB::table('expenses AS e')
            ->join('users AS u', 'e.user_id', 'u.id')
            ->join('detail_expenses AS de', 'e.id', 'de.expense_id')
            ->join('category_expenses AS ce', 'de.category_id', 'ce.id')
            ->where('u.id', $user_id)
            ->where(DB::raw('YEAR(de.date)'), '>', $five_years_previously)
            ->select(
                'e.*',
                'u.*',
                'de.id AS detail_id',
                'de.name AS name_expenses',
                'de.description AS description',
                'de.sub_total AS sub_total',
                'de.date AS date',
                'ce.id AS category_id',
                'ce.name AS category_name'
            )
            ->orderBy('de.date', 'DESC')
            ->get();

        // change date format
        $this->formatDate($expenses);

        // Get Category Data for Filter
        $category_expenses = CategoryExpense::orderBy('name', 'ASC')->get();
        $category_expense_filtered = $this->getCategoryFilter($category_expenses, $expenses);

        // Get Date Data for Filter
        $date_expense = DetailExpense::orderBy('date', 'DESC')
            ->select('date')
            ->get();
        $date_expense_filtered = $this->getDateFilter($date_expense, $expenses);


        // INCOMES SECTION
        $incomes = DB::table('incomes AS i')
            ->join('users AS u', 'i.user_id', 'u.id')
            ->join('detail_incomes AS di', 'i.id', 'di.income_id')
            ->join('category_incomes AS ci', 'di.category_id', 'ci.id')
            ->where('u.id', $user_id)
            ->where(DB::raw('YEAR(di.date)'), '>', $five_years_previously)
            ->select(
                'i.*',
                'u.*',
                'di.id AS detail_id',
                'di.name AS name_incomes',
                'di.description AS description',
                'di.sub_total AS sub_total',
                'di.date AS date',
                'ci.id AS category_id',
                'ci.name AS category_name'
            )
            ->orderBy('di.date', 'DESC')
            ->get();

        // change date format
        $this->formatDate($incomes);

        // Get Category Data for Filter
        $category_incomes = CategoryIncome::orderBy('name', 'ASC')->get();
        $category_income_filtered = $this->getCategoryFilter($category_incomes, $incomes);

        // Get Date Data for Filter
        $date_income = DetailIncome::orderBy('date', 'DESC')
            ->select('date')
            ->get();
        $date_income_filtered = $this->getDateFilter($date_income, $incomes);


        // PROFIT SECTION
        // $data_total_expenses = Expense::where('user_id', $user_id)->get();
        // $data_total_incomes = Income::where('user_id', $user_id)->get();
        $datas_expense_last_year = Expense::where('user_id', $user_id)->where(DB::raw('YEAR(date)'), '!=', $current_year)->get();
        $datas_income_last_year = Income::where('user_id', $user_id)->where(DB::raw('YEAR(date)'), '!=', $current_year)->get();
        
        $expenses_current_year = Expense::where('date', 'LIKE', '%' . $current_year . '%')->where('user_id', $user_id)->get();
        $incomes_current_year = Income::where('date', 'LIKE', '%' . $current_year . '%')->where('user_id', $user_id)->get();
        
        $total_expense_current_year = $this->totalPrice($expenses_current_year);
        $total_income_current_year = $this->totalPrice($incomes_current_year);
        $profit_current_year = $total_income_current_year - $total_expense_current_year;

        $total_expense_last_year = $this->totalPrice($datas_expense_last_year);
        $total_income_last_year = $this->totalPrice($datas_income_last_year);
        $total_profit_last_year = $total_income_last_year - $total_expense_last_year;
        
        // $total_expense = $this->totalPrice($data_total_expenses);
        // $total_income = $this->totalPrice($data_total_incomes);
        $total_profit = $total_profit_last_year + $profit_current_year;

        $loan = 0;
        // Check if have debt or not
        if ($total_profit_last_year < 0) {
            $loan = abs($total_profit_last_year);
        }

        // CHART DATA SECTION
        $result_income = $this->getDateChart($incomes_current_year);
        $result_expense = $this->getDateChart($expenses_current_year);
    

        // ========================================== //
        // return $total_profit_last_year;
        return Inertia::render('Dashboard', compact(
            'incomes',
            'expenses',
            'category_income_filtered',
            'category_expense_filtered',
            'date_income',
            'date_expense',
            'date_income_filtered',
            'date_expense_filtered',
            'total_income_current_year',
            'total_expense_current_year',
            'profit_current_year',
            'total_profit',
            'loan',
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
