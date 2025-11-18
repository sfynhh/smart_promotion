<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Phpml\Association\Apriori;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\IOFactory;
// use Illuminate\Routing\Controller as BaseController;


class DashboardController extends Controller
{

    public function index()
    {
       
        return view('partials.topbar');
    }

    public function importTemplate(){
         $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'], // Set the border color code here (e.g., black)
                    ],
                ],
            ];

        $sheet = $this->excel->getActiveSheet();
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->setTitle('Data Sales');
        $sheet->setCellValue('A1', 'Transaction ID');
        $sheet->setCellValue('B1', 'Product');

        $sheet->getStyle('A1:B2')->applyFromArray($styleArray);

        $writer = IOFactory::createWriter($this->excel, 'Xlsx');
        $pathfile='assets/templateImport/templateImport.xlsx';
        $writer->save($pathfile);

        return redirect($pathfile);
    }

    public function runApriori(){

         $validator = $this->validator->make($this->request->all(), [
                 'file_doc' => 'required|mimes:xlsx,xls,csv'
            ]);


        if ($validator->fails()) {
            $res = response()->json([
                'status' => 'failed',
                'errors' => $validator->errors(),
            ]);
        }else{
            // Ambil file dari form
            $file = $this->request->file('file_doc');
            $min_sup = $this->request->post('min_support');
            $min_con = $this->request->post('min_confidence');
            // Buat reader PhpSpreadsheet
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
    
            // Ambil data sebagai array
            $data = $sheet->toArray();

            array_shift($data); // Hapus header

            $insertData = [];
            $dataset = [];
            $i=1;
               
                $insertProcess = [
                             'id_process' => $this->processDataSetModel->makeUniquId('PR'),
                             'min_support_process' => $min_sup/100,
                             'min_confidence_process' => $min_con/100,
                             'id_client_process' => $this->isLogin ? $this->auth->id_client_fk : 'null' ,
                            ];
                foreach ($data as $row) {
                    // Pastikan kolom 'items' ada (kolom ke-2)
                     if (!empty($row[0]) && !empty($row[1])) {

                        if($this->isLogin){
                            if ($i==1){
                                // $this->dataSetModel->where('id_client_result', $this->auth->id_client_fk)->delete();
                                $this->processDataSetModel->where('id_client_process', $this->auth->id_client_fk)->where('status_process', 'unsave')->delete();
                            }
                            $insertData[] = [
                              'id_data_set' => $this->dataSetModel->makeUniquId('DS', $i),
                              'id_group_set' => $insertProcess['id_process'],
                               'no_sales' => trim($row[0]),
                               'value_data_set' => trim($row[1]), // simpan langsung string produk
                               'id_client_data_set' => $this->auth->id_client_fk,
                           ];
                        }

                         $items = array_map('trim', explode(',', $row[1]));
                         $dataset[] = $items;
                    }
                    $i++;
                }
                  if($this->isLogin){
                        
                        $this->processDataSetModel->create($insertProcess);

                        $insertRules = [
                            'id_set_rule' => $this->rulesModel->makeUniquId('RL'),
                            'min_support' => $min_sup/100,
                            'min_confidence' => $min_con/100,
                            'id_client_set_rule' => $this->auth->id_client_fk,
                        ];

                        $this->rulesModel->where('id_client_set_rule', $this->auth->id_client_fk)->delete();
                        $this->rulesModel->insert($insertRules);
                        
                        $this->dataSetModel->insert($insertData);
                    }

                // $transactions = TransactionItem::pluck('product')->toArray();
                // $dataset = array_map(fn($p) => array_map('trim', explode(',', $p)), $transactions);

                $associator = new Apriori($min_sup/100,  $min_con/100 );
                  // 3. Lakukan Training (Menemukan Pola)
                $labels  = [];
                $associator->train($dataset, $labels);

                // 4. Ambil Aturan Asosiasi yang Ditemukan
                $rules = $associator->getRules();
                $itemsets = $associator->apriori(); // Menampilkan frequent itemsets
                // Coba tampilkan hasil
                // dd($insertData, $dataset);

                if($this->isLogin){
                    $insertResult = [];
                    $ir=1;
                    foreach ($rules as $rule) {
                        $insertResult[] = [
                            'id_result_data_set' => $this->resultDataSetModel->makeUniquId('RD', $ir),
                            'antecedent' => implode(',', $rule['antecedent']),
                            'consequent' => implode(',', $rule['consequent']),
                            'support' =>  round($rule['support'], 2),
                            'confidence' => round($rule['confidence'], 2),
                            'id_process_data_set_fk' => $insertProcess['id_process'],
                        ];
                        $ir++;
                    }
                    $this->resultDataSetModel->insert($insertResult);
                }

                 $res = response()->json([
                            'status' => 'success',
                            'result' => $rules,
                        ]);
            
        }

        return $res;
    }

    public function saveResult(){
      
            $this->processDataSetModel->where('id_client_process', $this->auth->id_client_fk)->where('status_process', 'unsave')
            ->update(['status_process' => 'saved']);

            $res = response()->json([
                'status' => 'success',
                'message' => 'Hasil berhasil disimpan',
            ]);
      
        return $res;
    }


    public function tesApriori()
    {
        // 1. Dataset Transaksi
        $dataset = [
                    ['P1', 'P3', 'P5'],
                    ['P2', 'P4', 'P6', 'P8'],
                    ['P1', 'P2', 'P3', 'P7'],
                    ['P3', 'P5', 'P9'],
                    ['P1', 'P2', 'P4', 'P8', 'P10'],
                    ['P2', 'P3', 'P6', 'P7'],
                    ['P4', 'P5', 'P9'],
                    ['P1', 'P3', 'P6', 'P8'],
                    ['P2', 'P7', 'P9'],
                    ['P1', 'P2', 'P3', 'P5'],
                    ['P4', 'P6', 'P8', 'P10'],
                    ['P1', 'P3', 'P7', 'P9'],
                    ['P2', 'P4', 'P5'],
                    ['P3', 'P5', 'P8', 'P10'],
                    ['P1', 'P6', 'P7', 'P9'],
                ];

            $labels  = [];

        // 2. Inisialisasi Apriori Associator
        // Min Support = 0.4 (40%) dan Min Confidence = 0.75 (75%)
        $associator = new Apriori($support = 0.4, $confidence = 0.75 );

        // 3. Lakukan Training (Menemukan Pola)
        $associator->train($dataset, $labels);

        // 4. Ambil Aturan Asosiasi yang Ditemukan
        $rules = $associator->getRules();
        $itemsets = $associator->apriori(); // Menampilkan frequent itemsets
        echo "<pre>";
        print_r($rules);
        echo "</pre>";

        // echo "\n### B. Aturan Asosiasi yang Kuat\n";
        // $i = 1;
        // foreach ($rules as $rule) {
        //     $antecedent = implode(' dan ', $rule['antecedent']);
        //     $consequent = implode(' dan ', $rule['consequent']);
        //     $support_percent = round($rule['support'] * 100);
        //     $confidence_percent = round($rule['confidence'] * 100);

        //     echo "$i. Jika dibeli **{$antecedent}**, maka direkomendasikan **{$consequent}**\n";
        //     echo "   (Support: {$support_percent}%, Confidence: {$confidence_percent}%)\n";
        //     $i++;
        // }
                
    }
}
