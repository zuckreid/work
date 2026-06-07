<?php
$needDataTables = true;
require_once('../files/header.php');
$user->IsLogged();
$userHasOpertions = $user->hasOperations();
?>
<style>
    .dataTables_length,
    .dataTables_info,
    .main-nav,
    .footer,
    .dataTables_filter,
    .dataTables_processing,
    .dataTables_paginate {
        display: none;
    }
    .dataTables_wrapper .dataTables_info {
        padding: 0;
        margin: 0;
    }
    .cell-border {
        border-bottom: 0 !important;
    }
    .cell-border thead {
         display: none;
    }
    table {
        width: 400px !important;
        box-shadow: none !important;
        margin-left: -2px !important;
    }
    .sorting_1 {
        display: none;
        border: 0;
    }
    td {
        border-style: dotted !important;
        border-top: none !important;
        border-bottom: none !important;
        border-right: none !important;
        padding: 0 0px !important;
        font-size: 16px !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    p {
        position: absolute !important;
        margin-top: 3px;
    }
    .border_1 {
        margin-left: 68px;
    }
    .border_2 {
        margin-left: 161px;
    }

    tr {
        display: block !important;
  padding-top: 10px !important;
}


</style>

<table id="referred-users" class="cell-border" cellspacing="0" width="100%" style="box-shadow:0px 0px 16px 0px rgba(86, 77, 77, 0.21);">
<thead>
<tr>
	<th></th>
	<th></th>
	<th></th>
	<th></th>
</tr>
</thead>

</table> 

<br><br>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
        $(document).ready(function() {
    $('#referred-users').DataTable( {
        "order": [[0, "desc"]],
        "processing": true,
        "serverSide": true,
        "bProcessing": true,
        "bServerSide": true,
        "ajax": "../files/SSP/referred-users.php",
        "language": {
            "processing": "Подождите...",
            "search": "Поиск:",
            "lengthMenu": "Показать _MENU_ записей",
            "info": "_TOTAL_",
            "infoEmpty": "0",
            "infoFiltered": "(отфильтровано из _MAX_ записей)",
            "infoPostFix": "",
            "loadingRecords": "Загрузка записей...",
            "zeroRecords": "Записи отсутствуют.",
            "emptyTable": "<h2>НЕТ ДАННЫХ</h2>",
            "paginate": {
                "first": "Первая",
                "previous": "Предыдущая",
                "next": "Следующая",
                "last": "Последняя"
            },
            "aria": {
                "sortAscending": ": активировать для сортировки столбца по возрастанию",
                "sortDescending": ": активировать для сортировки столбца по убыванию"
            },
            "select": {
                "rows": {
                    "_": "Выбрано записей: %d",
                    "0": "Кликните по записи для выбора",
                    "1": "Выбрана одна запись"
                }
            }
        }
    } );

} );
</script>
<?php
require_once('../files/footer.php');
?>