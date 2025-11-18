<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables; 


class DataSetController extends Controller
{
    public function index()
    {   
        if (!$this->isLogin) {
            return redirect('/Login');
        }
        
        return view('partials.topbar');
    }

    public function getDataSetList()
    {
        $data = $this->dataSetModel->with('process_data_set')->where('id_client_data_set', $this->auth->id_client_fk)->where('status_data_set', '1');
        // ->whereHas('process_data_set', function($q) {
        //     $q->where('status_process', 'saved');
        // });

            // $searchColumns = ['value_data_set', 'no_sales', 'id_data_set'];
            // $length = $this->request->input('length');
            // $start = $this->request->input('start');
            // // Filter custom
            // if ($this->request->filled('search.value')) {
            //     $searchValue = $this->request->input('search.value');
            //     $data->whereLike($searchColumns, $searchValue );
            // }
            // if ($length != -1) {
            //     $data->skip($start)->take($length); // Eloquent version
            //     // atau $data->offset($start)->limit($length); // Query Builder version
            // }
        // $results = $data->get()->toArray();S
        // dd($results, $this->request->all());
        $listOfDAta = DataTables::of($data);
        $listOfDAta->editColumn('id_data_set', fn($row)=>$row->id_data_set);
        $listOfDAta->editColumn('no_sales', fn($row)=>$row->no_sales);
        $listOfDAta->editColumn('value_data_set', fn($row)=>$row->value_data_set);
        $listOfDAta->editColumn('created_at', fn($row) => $row->created_at->format('d M Y'));
        $listOfDAta->rawColumns(['id_data_set', 'no_sales', 'value_data_set', 'created_at']);
        // $listOfDAta->make(true);
        return $listOfDAta->make(true);
    
    }   
}
