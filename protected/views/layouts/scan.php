<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?php echo CHtml::encode($this->pageTitle); ?></title>

    <!-- Bootstrap Core CSS -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/metisMenu/metisMenu.min.css" rel="stylesheet">

    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/datatables-plugins/dataTables.bootstrap.css" rel="stylesheet">

    <!-- DataTables Responsive CSS -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/datatables-responsive/dataTables.responsive.css" rel="stylesheet">
    
    <!-- Date picker -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/css/bootstrap-datepicker.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/css/sb-admin-2.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/morrisjs/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">


    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/css/select2.min.css" rel="stylesheet" />

    
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/jquery/jquery.min.js"></script>
    
    <link rel="icon" href="<?php echo Yii::app()->baseUrl?>/images/favicon.ico" type="image/x-icon">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style type="text/css">
        .aLink{
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <div id="page-wrapper" style="margin:0!important;">
            <div class="alertMsgBox" style="display: none"></div>
            <?php echo $content?>
        </div>
        <!-- /#page-wrapper -->

<!-- /.modal -->
    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    

    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/metisMenu/metisMenu.min.js"></script>

    <!-- Morris Charts JavaScript -->
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/raphael/raphael.min.js"></script>
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/morrisjs/morris.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/js/sb-admin-2.js"></script>

    <!-- DataTables JavaScript -->
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/datatables/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/datatables-plugins/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/datatables-responsive/dataTables.responsive.js"></script>
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/js/select2.min.js"></script>
    <script type="text/javascript">
        var baseUrl = '<?php echo Yii::app()->baseUrl?>';
        var controller = '<?php echo Yii::app()->controller->id?>';
        var action = '<?php echo Yii::app()->controller->action->id;?>';


        $('#dataTables').DataTable({
            iDisplayLength : 50,
            responsive: true,
            aaSorting: [],
            aoColumnDefs: [
                { "bSearchable": false, "aTargets": [ 0 ] }
            ],
            lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
            order: [[ 0, "desc" ]]
        });

        $('#sizeTable').DataTable({
            iDisplayLength : 50,
            responsive: true,
            aaSorting: [],
        });

        $('.select2').select2();
        // $('.select2_main').select2({
        //   ajax: {
        //     url: baseUrl+'/dashboard/fetchall',
        //     dataType: 'json',
        //     data: function (params) {
        //       var query = {
        //         search: params.term,
        //         type: 'public'
        //       }

        //       // Query parameters will be ?search=[term]&type=public
        //       return query;
        //     }
        //     // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
        //   }
        // });

        $(".select2_main").select2({
          ajax: {
            url: baseUrl+'/dashboard/fetchall',
            dataType: 'json',
            delay: 250,
            data: function (params) {
              return {
                q: params.term, // search term
                page: params.page
              };
            },
            processResults: function (data) {
                return {
                  results: data
                };
            },
            cache: true
          },
          placeholder: 'Block# / Trans #',
          minimumInputLength: 2,
        });


        var getUrlParameter = function getUrlParameter(sParam) {
            var sPageURL = window.location.search.substring(1),
                sURLVariables = sPageURL.split('&'),
                sParameterName,
                i;
            for (i = 0; i < sURLVariables.length; i++) {
                sParameterName = sURLVariables[i].split('=');

                if (sParameterName[0] === sParam) {
                    return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
                }
            }
            return false;
        };

        if(controller=='booking' && action == 'index'){
            var isInitialized = false;
            var flag_status = getUrlParameter('flag_status');
            var payment = getUrlParameter('payment');
            var documentFlag = getUrlParameter('documentFlag');
            var searchType = 'regNo';
            var bookingDatatable =$('#dataTablesServer').DataTable({
                "drawCallback": function( settings ) {
                    if(settings.iDraw == 1){
                        $('<div class="pull-right">&nbsp;&nbsp;Search Column: &nbsp;<select class="form-control" style="height:30px!important" id="searchType"><option value="plot">Plot #</option><option value="regNo" selected>File #</option><option value="name">Name</option><option value="cnic">CNIC</option><option value="number">Mobile Number</option></select></div>').appendTo(".dataTables_filter");
                    }
                    
                },
                iDisplayLength : 50,
                responsive: true,
                aaSorting: [],
                aoColumnDefs: [
                    { "bSearchable": false, "targets": [ 0 ] },
                    { "orderable": false, "targets": [ 3,4,5,6 ]  }
                ],
                lengthMenu: [ [50, 100, 200, -1], [50, 100, 200, "All"] ],
                order: [[ 0, "desc" ]],
                //ajax: baseUrl+'/player/fetchAll',
                ajax: {
                    url: baseUrl+'/booking/fetchAll',
                    data: function (d) {
                        d.flag_status = flag_status;
                        d.payment = payment;
                        d.documentFlag = documentFlag;
                        d.searchType = $('#searchType').val()??searchType;
                    }
                },
                processing: true,
                serverSide: true
            });

            $('body').on('change', '#searchType', function (e) {
                bookingDatatable.search( '' ).columns().search( '' ).draw();
            });
            
        }

        if(controller=='expenses' && action == 'index'){
            var isInitialized = false;
            var searchType = 'regNo';
            var bookingDatatable =$('#dataTablesExpenseServer').DataTable({
                "drawCallback": function( settings ) {
                    if(settings.iDraw == 1){
                        $('<div class="pull-right">&nbsp;&nbsp;Search Column: &nbsp;<select class="form-control" style="height:30px!important" id="searchType"><option value="desc">Description</option><option value="hoa">H.O.A</option><option value="paid_to">Paid To</option><option value="status">Status</option><option value="ref">Ref No.</option></select></div>').appendTo(".dataTables_filter");
                    }
                    
                },
                iDisplayLength : 50,
                responsive: true,
                aaSorting: [],
                aoColumnDefs: [
                    { "bSearchable": false, "targets": [ 0 ] },
                    { "orderable": false, "targets": [ 3,4,5,6 ]  }
                ],
                lengthMenu: [ [50, 100, 200, -1], [50, 100, 200, "All"] ],
                order: [[ 0, "desc" ]],
                //ajax: baseUrl+'/player/fetchAll',
                ajax: {
                    url: baseUrl+'/expenses/fetchAll',
                    data: function (d) {
                        d.searchType = $('#searchType').val()??searchType;
                    }
                },
                processing: true,
                serverSide: true
            });

            $('body').on('change', '#searchType', function (e) {
                bookingDatatable.search( '' ).columns().search( '' ).draw();
            });
        }
    </script>
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/js/jquery.mask.min.js"></script>
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/js/bootstrap-datepicker.min.js"></script>
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/dist/js/custom.js"></script>
    
</body>

</html>
