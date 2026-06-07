<?php
	require_once('files/header.php');
?>
	<section class="page-section" style="overflow:auto;">
		<div class="row col-lg-12 col-center m-t-10">
			<table id="otzyv" class="cell-border" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th>ID</th>
						<th>Комментарий</th>
						<th>Имя</th>
						<th>Дата</th>
						<th>Звёзды</th>
						<th>Редактировать</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>Комментарий</th>
						<th>Имя</th>
						<th>Дата</th>
						<th>Звёзды</th>
						<th>Редактировать</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</section>
<?php
	require_once('files/footer.php');
?>
<script>
$(document).ready(function() {
    var table = $('#otzyv').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax": "files/SSP/otzyvy.php"
	});
});


$(document).ready(function() {
  var oTable = $('#otzyv').dataTable();

  // Sort immediately with columns 0 and 1
  oTable.fnSort( [[0,'desc']] );
} );

</script>