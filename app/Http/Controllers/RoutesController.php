<?php

namespace App\Http\Controllers;

use Phpml\Association\Apriori;

// use Illuminate\Routing\Controller as BaseController;


class RoutesController extends Controller
{
    
    public function index()
    {   
            
        $routes = $this->request->post('routes');
        
        if ($routes=='/' || $routes==''){

            $contenView=view('main.dashboard.index')->render() ;
          
        }else if ($routes=='DataSet'){
            
            $contenView='<div >Data SET under development</div>';
            
        }else if ($routes=='History'){
           
             $contenView='<div >History under development</div>';
        }else{
            $contenView='<div >Page not found 404</div>';
        }

        if(!$this->isLogin && ($routes!='/' && $routes!='')) {
            $contenView='Login';
        }


        echo json_encode(array('status' => 'ok;', 'text' => '', 'contentView'=>$contenView));
    }
}
