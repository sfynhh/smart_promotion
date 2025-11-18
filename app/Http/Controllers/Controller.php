<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Phpml\Association\Apriori;
use App\Models\User;
use App\Models\ClientModel;
use App\Models\DataSetModel;
use App\Models\RulesModel;
use Illuminate\Support\Facades\Auth;
use App\Models\ProcessDataSetModel;
use App\Models\ResultDataSetModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;

use PhpOffice\PhpSpreadsheet\Style\Font;






class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected $request;
    protected $validator;
    protected $userModel;

    protected $dataSetModel;
    protected $rulesModel;

    protected $clientModel;
    protected $str;
    protected $auth;
    protected $excel;
    protected $isLogin;
    protected $processDataSetModel;
    protected $resultDataSetModel;

    public function __construct(Request $request, ValidationFactory $validator, Str $str,)
    {
        $this->request = $request;
        $this->validator =  $validator;
        $this->userModel = new User();
        $this->excel = new Spreadsheet();
        $this->clientModel = new ClientModel();
        $this->dataSetModel = new DataSetModel();
        $this->rulesModel = new RulesModel();
        $this->processDataSetModel = new ProcessDataSetModel();
        $this->resultDataSetModel = new ResultDataSetModel();
        $this->str = $str;

        $this->middleware(function ($request, $next) {
            $this->auth = Auth::user(); // user yang sedang login
            $this->isLogin = Auth::check();
            view()->share('authUser', $this->auth); // otomatis tersedia di semua view
            return $next($request);
        });
    }
}
