<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class HistoryController extends Controller
{
     public function index()
    {   
        if (!$this->isLogin) {
            return redirect('/Login');
        }
        
        return view('partials.topbar');
    }

    public function getHistoryList()
    {
        $data = $this->processDataSetModel->where('id_client_process', $this->auth->id_client_fk)->where('status_process', 'saved');

            // $searchColumns = ['id_process', 'min_support_process', 'min_confidence_process'];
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
        $listOfDAta->editColumn('id_process', fn($row)=>$row->id_process);
        $listOfDAta->editColumn('min_support_process', fn($row)=>$row->min_support_process*100 . '%');
        $listOfDAta->editColumn('min_confidence_process', fn($row)=>$row->min_confidence_process*100 . '%');
        $listOfDAta->editColumn('created_at', fn($row) => $row->created_at->format('d M Y'));
       
        $listOfDAta->editColumn('result', function($row){
            
            return '<button type="button" onclick="showResult(\''.$row->id_process.'\')" class="btn btn-sm btn-primary"><i class="fa-solid fa-eye"></i>View Result</button>';
        });

         $listOfDAta->rawColumns(['id_process', 'min_support_process', 'min_confidence_process', 'created_at', 'result']);
        // $listOfDAta->make(true);
        return $listOfDAta->make(true);
    }
    
    public function getHistoryResult(){
        $data = $this->resultDataSetModel->where('id_process_data_set_fk', $this->request->input('id_process'))->get();
        return response()->json([
            'data' => $data
        ]);
    }
}
