<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>ERPCCIA | Cámara de Comercio e Industria de Arequipa</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/fontawesome/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/css/ionicons.min.css">
   <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/css/fixedHeader.bootstrap.min.css">
   <!-- Select 2 -->
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/css/select2.css">
  <!-- Clock Picker -->
  <!-- <link rel='stylesheet' href='<?php echo base_url() ?>/public/clockpicker/bootstrap-clockpicker.css'> -->
  <!-- Clock Picker -->
  <!-- <link rel='stylesheet' href='<?php echo base_url() ?>/public/bootstrap-datepicker/dist/css/bootstrap-datepicker.standalone.min.css'> -->
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/css/AdminLTE.min.css">
  <!-- Style edit -->
  <link rel="stylesheet" href="<?php echo base_url() ?>/public/css/style.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <!-- <link rel="stylesheet" href="<?php echo base_url() ?>assets/dist/css/skins/_all-skins.min.css"> -->
  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <style>
    table tr th, table tr, table tr td{
        border:1px solid #000;
    }
    @page 
    {
        size:  auto;   /* auto es el valor inicial */
        margin: 7mm 7mm 7mm 20mm;  /* afecta el margen en la configuración de impresión */
    }
  </style>
 </head>
<body class="hold-transition skin-black-light sidebar-collapse sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
    <div class="container" style="margin-top: 20px;">
        <table class="table table-bordered" style="margin-top: 100px;border:1px solid #000;">
            <tr>
                <th colspan="4" class="text-uppercase h4"><strong>Datos generales:</strong></th>
            </tr>
            <tr>
                <th colspan="1">RUC:</th>
                <td><?= $ruc ?></td>
            </tr>
            <tr>
                <th colspan="1">Razón Social:</th>
                <td colspan="3">
                    <!-- <textarea class="form-control" rows="3"></textarea> -->
                    <input type="text" class="form-control" value="<?= $razon ?>">
                </td>
            </tr>
            <tr>
                <th colspan="1">Dirección:</th>
                <td colspan="3">
                    <textarea rows="2" class="form-control" style="background-color:#fff;"><?= $direccion ?></textarea>
                </td>
            </tr>
            <tr>
                <th>Teléfonos:</th>
                <td>
                    <input type="text" class="form-control" value="<?= $telefono ?>">
                </td>
                <th>Página Web:</th>
                <td>
                    <?= $web ?>
                </td>
            </tr>
            <tr>
                <th>Categoría:</th>
                <td>
                    <select name="" class="form-control" id="">
                        <option value="">1RA A</option>
                        <option value="">1RA B</option>
                        <option value="">1RA C</option>
                        <option value="">2DA</option>
                        <option value="">3RA</option>
                        <option value="">4TA</option>
                        <option value="">5TA</option>
                        <option value="">5TA A</option>
                        <option value="">6TA</option>
                    </select>
                </td>
                <th>Fecha de ingreso:</th>
                <td>
                    <input type="text" class="form-control" value="<?= $ingreso ?>">
                </td>
            </tr>
            <tr>
                <th colspan="4"  class="text-uppercase h4"><strong>SECTOR ECONOMICO AL QUE PERTENECE SU ACTIVIDAD:</strong></th>
            </tr>
            <tr>
                <th colspan="4">Háganos una breve descripción de la actividad que realiza su empresa</th>
            </tr>
            <tr>
                <td colspan="4">
                    <textarea rows="2" class="form-control" style="background-color:#fff;"><?= $sector ?></textarea>
                </td>
            </tr>
            <tr>
                <th colspan="4" class="text-uppercase h4"><strong>Representante legal</strong></th>
            </tr>
            <tr>
                <td colspan="4" class="text-uppercase"><?= $representante ?></td>
            </tr>
            <tr>
                <th colspan="2" class="text-uppercase h4"><strong>Comité gremial 1:</strong></th>
                <th colspan="2" class="text-uppercase h4"><strong>Comité gremial 2:</strong></th>
            </tr>
            <tr>
                <th>Comité gremial:</th>
                <td class="text-uppercase"><?= $comite1 ?></td>
                <th>Comité gremial:</th>
                <td class="text-uppercase">
                    <input type="text" class="form-control" value="<?= $comite2 ?>">
                </td>
            </tr>
            <tr>
                <th>Subcomité gremial:</th>
                <td class="text-uppercase"><?= $scomite1 ?></td>
                <th>Subcomité gremial:</th>
                <td class="text-uppercase">
                    <input type="text" class="form-control" value="<?= $comite3 ?>">
                </td>
            </tr>
            <tr>
                <th></th>
                <td class="text-uppercase" style="height:50px;"><?= $scomite2 ?></td>
                <th></th>
                <td class="text-uppercase" style="height:50px;"><?= $scomite4 ?></td>
            </tr>
            <tr>
                <th colspan="4" class="text-uppercase h4"><strong>Observaciones:</strong><br>
                    <textarea rows="3" class="form-control" style="background-color:#fff;"></textarea>
                </th>
            </tr>
            <!-- <tr>
                <td colspan="4" style="height:180px;"></td>
            </tr> -->
        </table>
    </div>
</div>
