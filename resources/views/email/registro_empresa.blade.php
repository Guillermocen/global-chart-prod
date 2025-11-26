<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<title></title>
	<style type="text/css">
		* {
			font-size: 16px;
			font-family: arial;
		}
		body, h2, li {
			color: #000000;
			display: block;
		}

		h2 {
			text-align: center;
			display: block;
			margin: auto;
			font-size: 1.8rem;
		}

		ul {
			margin: 0;
			padding: 0;
			display: block;
			list-style-type: none;
		}
		li:first-child {
			border-top: 1px solid #000000;
		}
		li {
			padding: 10px;
			font-size: 1rem;
			border-bottom: 1px solid #000000;
		}
		li:last-child {
			border-bottom: none;
		}

		.sobre {
			display: block;
			width: 1300px;
			background: #F2F2F2;
			border: 1px solid #000000;
		}
	</style>
</head>
<body>
	<div class="sobre">
		<h2>Registro Interno de Proveedores</h2>
		<ul>
			@foreach($dataForm as $data)
				<li>
					<strong>{{ $formFieldNames[$loop->iteration - 1] }} &nbsp; &nbsp;</strong>
					@if ($data == null)
						-- No suministrado --
					@else
						{{ $data }}
					@endif
				</li>
			@endforeach
		</ul>
	</div>
</body>
</html>