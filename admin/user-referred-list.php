<?php
	require_once('files/header.php');
?>
	<section class="page-section" style="overflow:auto;">
		<div class="row col-lg-12 col-center m-t-10">
			<table id="users-referred" class="cell-border" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th>ID</th>
						<th>Пользователь</th>
						<th>Выплата</th>
						<th>Дата</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>Пользователь</th>
						<th>Выплата</th>
						<th>Дата</th>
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
    var table = $('#users-referred').DataTable( {
        "processing": true,
        "serverSide": true,
		    "scrollX": "200px",
        "scrollCollapse": true,
        "ajax": "files/SSP/referred.php"
    });
});
</script>
