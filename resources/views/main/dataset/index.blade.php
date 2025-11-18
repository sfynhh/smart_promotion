      <div class="container pd-x-0 pd-lg-x-10 pd-xl-x-0">
        <div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
          <div>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-style1 mg-b-10">
                <li class="breadcrumb-item"><a href="#">Smart Promotion</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Set</li>
              </ol>
            </nav>
            <h4 class="mg-b-0 tx-spacing--1">DATA SET</h4>
          </div>
        </div>
         <div class="row row-xs">
          <div class="col-lg-12 col-xl-12">

                    <div data-label="Example" class="df-example demo-table">
                        <table id="tableDataSet" class="table table-striped">
                            <thead class="thead-colored thead-primary"  >
                            <tr>
                                <th class="wd-20p">ID</th>
                                <th class="wd-25p">No Sales</th>
                                <th class="wd-20p">Products</th>
                                <th class="wd-15p">Updated at</th>
                            </tr>
                            </thead>
                        </table>
                    </div><!-- df-example -->

          </div>
        </div>
    </div>

    <script>
      $(document).ready(function(){
            $('#tableDataSet').DataTable({
              scrollX: false,
            "processing": true,
            "serverSide": true,
            "order": false,
            "lengthMenu": [30, 60, 90, 120],
            "pageLength": 30,
            "ajax": {
                url: '{{ url('getDataSetList') }}',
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
                { data: 'id_data_set', name: 'id_data_set' },
                { data: 'no_sales', name: 'no_sales' },
                { data: 'value_data_set', name: 'value_data_set' },
                { data: 'created_at', name: 'created_at' },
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
    </script>