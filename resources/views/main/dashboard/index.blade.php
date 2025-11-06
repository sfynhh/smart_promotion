     <div class="container d-flex justify-content-center ht-100p">
      <div class="mx-wd-300 wd-sm-450 ht-100p d-flex flex-column align-items-center justify-content-center" style="width: 100%;">
            <div class="wd-70p wd-sm-300 mg-b-15" style="width:400px"><img src="{{asset('assets/img/banner-dash.jpg')}}" class="img-fluid" alt=""></div>
            <h4 class="tx-20 tx-sm-24">Upload Your Data Product</h4>
            <p class="tx-color-03 mg-b-30 tx-center">You have to set up data support and confidence before start procesing data</p>
            <div class="wd-60p  mg-b-40 justify-content-center ">
              <form id="formProcessData"  style="width:100%;text-align:center;">
                <input type="hidden" id="session_id" name="session_id" value="">
                <div class="d-flex flex-column flex-sm-row justify-content-center">
                        <?php 
                          $min_support = 30;
                          $min_confidence = 50;
                          if (Auth::check() && isset($authUser->client->setting_rule)){
                            $min_support = $authUser->client->setting_rule->min_support*100;
                            $min_confidence = $authUser->client->setting_rule->min_confidence*100;

                          }
                        ?>
                    <div class="form-group">
                      <label>Minimum Support 
                        <span class="tooltip-container">
                          <i class="fa-solid fa-circle-question"></i>
                          
                          <div class="tooltip-text">
                            <h3 style="color:white">What is Minimum Support?</h3>
                            Support menunjukkan presentase seberapa sering produk/kombinasi produk muncul bersama-sama dalam seluruh data set transaksi.
                            </div>
                        </span>
                        </label>
                      <div class="input-group">
                      
                        <input type="text" name="min_support" class="form-control min_rule" placeholder="support" value="{{ $min_support }}">
                        <span class="input-group-text">%</span>

                      </div>
                    
                    </div>
                    <div class="form-group mg-l-10">
                      <label>Minimum Confidence
                            <span class="tooltip-container">
                              <i class="fa-solid fa-circle-question"></i>
                              <div class="tooltip-text">
                                <h3 style="color:white">What is Minimum Confidence?</h3>
                                Confidence menunjukkan seberapa besar kemungkinan produk yang disarankan akan dibeli oleh pelanggan yang telah membeli produk/kelompok produk tertentu.
                              </div>
                            </span>
                          </label>
                      <div class="input-group">

                        <input type="text" name="min_confidence" class="form-control min_rule" placeholder="confidence" value="{{ $min_confidence }}">
                        <span class="input-group-text">%</span>
                      </div>
                    </div>
                </div>
                
                <div class="form-group">
                  <input type="file" class="image-preview-filepond">
                </div>
                <button type="button" id="processData" class="btn btn-brand-02 mg-sm-l-10 mg-t-10 mg-sm-t-0">Process Data</button>
                <button type="button" id="downloadTemplate" class="btn btn-success mg-sm-l-10 mg-t-10 mg-sm-t-0">Download Template</button>
              </form> 
              
                
            </div>
            <div class="wd-60p d-flex flex-column flex-sm-row mg-b-40" >
            
                <div class="table-responsive wd-100p" style="Display:none" id="resultCointainer">
                  <table class="table table-striped mg-b-0">
                    <thead class="thead-primary">
                      <tr>
                        <th scope="col">No</th>
                        <th scope="col">Produk/Kelompok Produk Dibeli</th>
                        <th scope="col">Promosi/Penawaran Produk di sarankan</th>
                        <th scope="col">Support</th>
                        <th scope="col">Confidence</th>
                      </tr>
                    </thead>
                    <tbody id="tbodyData">
                    

    
                    </tbody>
                  </table>
                </div><!-- table-responsive -->
    
            </div>
            <div class="wd-60p  mg-b-40 justify-content-center " style="text-align:center; display:none" id="saveContainer" >
                <button type="button" id="simpanData" class="btn btn-brand-02 mg-sm-l-10 mg-t-10 mg-sm-t-0">Simpan Hasil</button>
            </div>

          </div>
        </div>
         
        <script>
          $(document).ready(function(){
              $('.min_rule').inputmask({
                alias: 'decimal',
                groupSeparator: '',
                digits: 2,
                min: 0,
                max: 100,
                rightAlign: false,
                placeholder: '0',
                autoGroup: true,
                allowMinus: false,
                suffix: ''
            });

             let sessionId = localStorage.getItem('session_id');
                if (!sessionId) {
                    sessionId = crypto.randomUUID();
                    localStorage.setItem('session_id', sessionId);
                 
                }

                $('#session_id').val(sessionId);

             


            FilePond.registerPlugin(FilePondPluginFileValidateType);
            FilePond.registerPlugin(FilePondPluginImagePreview);
            FilePond.registerPlugin(FilePondPluginFileValidateSize);
            const fileUP = FilePond.create(document.querySelector(".image-preview-filepond"), {
                  credits: null,
                  allowImagePreview: true,
                  allowImageFilter: false,
                  allowImageExifOrientation: false,
                  required: true,
                  allowImageCrop: false,
                  name: 'file_doc',
                  storeAsFile: true,
                  labelIdle: 'Upload Document (Excel)',
                  acceptedFileTypes: ["application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"],
                  fileValidateTypeDetectType: (source, type) =>
                      new Promise((resolve, reject) => {
                          // Do custom type detection here and return with promise
                          resolve(type);
                      }),
              });

              $('#downloadTemplate').on('click', function(e){
                 window.location.href = "{{ asset('ImportTemplate') }}";
              });

              $('#processData').on('click', function(e){
                  e.preventDefault();
                  if (fileUP.getFiles().length === 0) {
                      alert('Please upload an Excel file before processing.');
                      return;
                  }

                  var form_data = new FormData($('#formProcessData')[0]);
                $.ajax({
                      url:"/RunApriori",
                      global:false,
                      async:true,
                      type:'post',
                      processData: false,
                      contentType: false,
                      dataType: 'json',
                      enctype: "multipart/form-data",
                      data: form_data,
                      headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      },
                      success : function(e) {
                          if(e.status == 'success') 
                          {
                                      $('#tbodyData').empty();
                                      var no = 1;
                                      e.result.forEach(function(item){
                                        var row = '<tr>'+
                                                  '<th scope="row">'+ no +'</th>'+
                                                  '<td><ul class="list-group p-0">';
                                        item.antecedent.forEach(function(prodA){
                                          row += '<li class="list-group-item p-1">'+ prodA +'</li>';
                                        });
                                        row += '</ul></td>'+
                                               '<td><ul class="list-group p-0">';
                                        item.consequent.forEach(function(prodB){
                                          row += '<li class="list-group-item p-1">'+ prodB +'</li>';
                                        });
                                        row += '</ul></td>'+
                                               '<td><span class="badge text-bg-secondary badge-result">'+ toPercent(item.support) +'</span></td>'+
                                               '<td><span class="badge text-bg-secondary badge-result">'+ toPercent(item.confidence) +'</span></td>'+
                                               '</tr>';
                                        $('#tbodyData').append(row);
                                        no++;
                                      });
                                      $('#saveContainer').show();
                                      $('#resultCointainer').show();
                          } else{

                          }
                          },
                      error :function(xhr, status, error) {
                          alert(xhr.responseText);
                          }

                  });

               
              });

              $('#simpanData').on('click', function(e){
                  e.preventDefault();
                  var authCheck = {{ Auth::check() ? 'true' : 'false' }};
                  if (!authCheck) {
                      alert('You must be logged in to save the results.');
                      return;
                  }
                  var form_data = new FormData($('#formProcessData')[0]);
                $.ajax({
                      url:"/SaveResult",
                      global:false,
                      async:true,
                      type:'post',
                      processData: false,
                      contentType: false,
                      dataType: 'json',
                      enctype: "multipart/form-data",
                      data: form_data,
                      headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      },
                      success : function(e) {
                          if(e.status == 'success') 
                          {
                              alert('Hasil proses berhasil disimpan.');
                              // $('#saveContainer').hide();
                          } else{
                              alert('Gagal menyimpan hasil proses.');
                          }
                          },
                      error :function(xhr, status, error) {
                            if (xhr.status === 401) {
                                  alert('Silakan login terlebih dahulu!');
                                  window.location.href = '/Login';
                              } else {
                                  alert('Terjadi kesalahan.');
                              }
                          }
                  });

               
              });
            
          });

          function toPercent(value, decimal = 0) {
            return (value * 100).toFixed(decimal) + '%';
          }



        </script>
        
    