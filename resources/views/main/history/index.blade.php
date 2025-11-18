      <div class="container pd-x-0 pd-lg-x-10 pd-xl-x-0">
        <div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
          <div>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-style1 mg-b-10">
                <li class="breadcrumb-item"><a href="#">Smart Promotion</a></li>
                <li class="breadcrumb-item active" aria-current="page">History</li>
              </ol>
            </nav>
            <h4 class="mg-b-0 tx-spacing--1">HISTORY</h4>
          </div>
        </div>
         <div class="row row-xs">
          <div class="col-lg-12 col-xl-12">

                    <div data-label="Example" class="df-example demo-table">
                        <table id="tableHistory" class="table table-striped">
                            <thead class="thead-colored thead-primary"  >
                            <tr>
                                <th class="wd-20p">ID</th>
                                <th class="wd-25p">Minimum Support</th>
                                <th class="wd-20p">Minimum Confidence</th>
                                <th class="wd-15p">Date Processing</th>
                                <th>Result</th>
                            </tr>
                            </thead>
                        </table>
                    </div><!-- df-example -->

          </div>
        </div>
    </div>
    <!-- MODAL EFFECTS -->
    <div class="modal fade" id="modalShowResult" tabindex="-1" role="dialog" aria-labelledby="modalShowResult" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content tx-14">
          <div class="modal-header">
            <h6 class="modal-title" id="exampleModalLabel3">Result </h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <span aria-hidden="true"></span>
            </button>
          </div>
          <div class="modal-body">

              <div class="table-responsive wd-100p" id="resultCointainer">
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
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary tx-13" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>


    <script>
      $(document).ready(function(){
            $('#tableHistory').DataTable({
              scrollX: false,
            "processing": true,
            "serverSide": true,
            "order": false,
            "lengthMenu": [30, 60, 90, 120],
            "pageLength": 30,
            "ajax": {
                url: '{{ url('getHistoryList') }}',
                type: "POST",
                headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      },
                // success : function(e) {
                //         // $('#loader_front').hide()
                //         // $('#loader_container').hide()
                // },
                // data : function(data){
                //     // data.periode =document.getElementById('bulan').value;
                // }

            },
             "columns": [
                { data: 'id_process', name: 'id_process' },
                { data: 'min_support_process', name: 'min_support_process' },
                { data: 'min_confidence_process', name: 'min_confidence_process'},
                { data: 'created_at', name: 'created_at' },
                { data: 'result', name: 'result' },
            ],
            "columnDefs": [{
                "defaultContent": "-",
                "targets": '_all',
                "orderable": false,
                // render: $.fn.dataTable.render.html()
            }],
            "language": {
                "processing": " <div class=\"spinner\"  style=\"margin-left: 40%;\"></div>",
            }
        });
      });

      function showResult(id_process){
          // alert(id_process);
          $('#tbodyData').empty();
          $.ajax({
              url : '{{ url('getHistoryResult') }}',
              type : 'POST',
              headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      },
              data : {
                  id_process : id_process
              },
              success : function(res){
                  $('#tbodyData').empty();
                  // console.log(res);
                  let data = res.data;
                  let no = 1;
                  data.forEach(element => {
                      let row = `<tr>
                                    <th scope="row">${no}</th>
                                    <td>${element.antecedent}</td>
                                    <td>${element.confidence }</td>
                                    <td>${element.support*100 + '%'}</td>
                                    <td>${element.confidence*100 + '%'}</td>
                                </tr>`;
                      $('#tbodyData').append(row);
                      no++;
                  });
                  
                  $('#modalShowResult').modal('show');
              },
              error : function(xhr, status, error){
                alert(xhr.responseText);
              }

          });
      }
    </script>