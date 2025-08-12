<?php 
include('config/koneksi.php');

include('config/function.php');
include('admin/proses/electre.php');
    // echo "<pre>";
    // print_r($_POST);
$electre = new electre;
$electre->setKonek($konek);
$electre->setJenis($_POST['jenis']);
$id_kriteria =  $electre->getAllNameKriteria($_POST['id_kriteria']);
$m_X = $electre->matrixX($_POST['id_kriteria']);
$kriterias = $m_X['kriteria'];
$m_R = $electre->matrixR($m_X);
$m_V = $electre->matrixV($m_R, $_POST['nilaiKriteria']);
$m_Saw = $electre->matrixVsaw($m_V);
$m_Rank = $electre->matrixRank($m_Saw, $_POST['nilaiKriteria']);
$CD_DD = $electre->hitungCDdanDD($m_V);
$dominan_CCnDD = $electre->dominan_CDDD($CD_DD, $electre->getAllAlternatif());
$aggregat_dominan = $electre->aggregateDominan($dominan_CCnDD);
$rank = $electre->ranking($aggregat_dominan);

$alternatifs = $electre->getAllNameAlternatif();
$bobots = $_POST['nilaiKriteria'];

?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css"> 

    <style>
        
        .table thead th{
            text-align: center;
            vertical-align: middle;
        }

        .table thead{
            background-color: #209334 ;
            color: white;
        }

        .table thead .kriteria{
            background-color: #1aab18;
            color: white;
        }
        th{
            text-align: center;
            vertical-align: middle;
        }
        tr{
            vertical-align: middle;
        }

    </style>
  </head>
  <body>
    
    <!-- <div class="container"> -->

   <?php include('navbar.php'); ?> 
      
    <div class="container"> 
        <nav aria-label="breadcrumb" >
            <ol class="breadcrumb" style="background-color: unset;">
                <li class="breadcrumb-item active" aria-current="page"><?php echo 'Hasil Perhitungan Elektre ';  ?></li>
            </ol>
        </nav>        

             
         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Keputusan (X)</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3"> 
                            <thead>
                                <?php $jmlKriteria = count($m_X['kriteria']); ?>
                                <tr valign="middle">
                                    <th valign="middle" rowspan="2" >Alternatif</th>
                                    <th valign="middle" colspan="<?= $jmlKriteria ?>">Kriteria</th>
                                </tr>
                                <tr valign="middle" class='kriteria'>
                                    <?php foreach($m_X['kriteria'] as $kriteria ){
                                        $namaKriteria = $kriteria['nama_kriteria'];
                                        echo "<th> $namaKriteria </th>";
                                    } ?>                               
                                </tr>
                            </thead>
                        <?php 
                            foreach($m_X['alternatif'] as $alt )
                            {
                        ?>
                            <tr>
                                <th><?= $alt['nama'] ?></th>
                                
                                <?php foreach($alt['nilai'] as $nilai ){                                    
                                    echo "<td> $nilai </td>";
                                }?>

                            </tr>
                            <?php }?>
                        </table>
                    </div>
                </div>
             </div>
         </div>   

         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Bobot Kriteria</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3"> 
                            <thead>
                                <tr>
                                    <th>Nama Kriteria</th>
                                    <th>Bobot Kriteria</th>
                                </tr>
                            </thead>
                                
                                <?php foreach($kriterias as $index => &$kk){ ?>

                                    <tr>
                                    <td> <?= $kk['nama_kriteria'] ?> </td> 
                                    <td> <?= $bobots[$index]; ?> </td> 
                                    </tr>

                                <?php } ?>

                        </table>
                    </div>
                </div>
             </div>
         </div>   

         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Normalisasi (R) Electre</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3"> 
                            <thead>
                                <?php $jmlKriteria = count($m_X['kriteria']); ?>
                                <tr valign="middle">
                                    <th rowspan="2" >Alternatif</th>
                                    <th colspan="<?= $jmlKriteria ?>">Kriteria</th>
                                </tr>
                                <tr class="kriteria">
                                    <?php foreach($m_R['kriteria'] as $kriteria ){
                                        $namaKriteria = $kriteria['nama_kriteria'];
                                        echo "<th> $namaKriteria </th>";
                                    } ?>                               
                                </tr>
                            </thead>
                        <?php 
                            foreach($m_R['alternatif'] as $alt )
                            {
                        ?>
                            <tr>
                                <th><?= $alt['nama'] ?></th>
                                
                                <?php foreach($alt['nilai'] as $nilai ){                                    
                                    echo "<td> $nilai </td>";
                                }?>

                            </tr>
                            <?php }?>
                        </table>
                    </div>
                </div>
             </div>
         </div>   

         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Normalisasi Terbobot (V) Electre</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3"> 
                            <thead>    
                                <?php $jmlKriteria = count($m_V['kriteria']); ?>
                                <tr valign="middle">
                                    <th rowspan="2" >Alternatif</th>
                                    <th colspan="<?= $jmlKriteria ?>">Kriteria</th>
                                </tr>
                                <tr class="kriteria" >
                                    <?php foreach($m_R['kriteria'] as $kriteria ){
                                        $namaKriteria = $kriteria['nama_kriteria'];
                                        echo "<th> $namaKriteria </th>";
                                    } ?>                               
                                </tr>
                            </thead>
                        <?php 
                            foreach($m_V['alternatif'] as $alt )
                            {
                        ?>
                            <tr>
                                <th><?= $alt['nama'] ?></th>
                                
                                <?php foreach($alt['nilai'] as $nilai ){                                    
                                    echo "<td> $nilai </td>";
                                }?>

                            </tr>
                            <?php }?>
                        </table>
                    </div>
                </div>
             </div>
         </div>

         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Normalisasi SAW</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3"> 
                            <thead>    
                                <?php $jmlKriteria = count($m_Saw['kriteria']); ?>
                                <tr valign="middle">
                                    <th rowspan="2" >Alternatif</th>
                                    <th colspan="<?= $jmlKriteria ?>">Kriteria</th>                                    
                                </tr>
                                <tr class="kriteria" >
                                    <?php foreach($m_Saw['kriteria'] as $kriteria ){
                                        $namaKriteria = $kriteria['nama_kriteria'];
                                        echo "<th> $namaKriteria </th>";
                                    } ?>                               
                                </tr>
                            </thead>
                        <?php 
                            foreach($m_Saw['alternatif'] as $alt )
                            {
                        ?>
                            <tr>
                                <th><?= $alt['nama'] ?></th>
                                
                                <?php foreach($alt['nilai'] as $nilai ){                                    
                                    echo "<td> $nilai </td>";
                                }?>

                            </tr>
                            <?php }?>
                        </table>
                    </div>
                </div>
             </div>
         </div>

         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Penjumlahan Normalisasi SAW</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3" id="table1"> 
                            <thead>    
                                <?php $jmlKriteria = count($m_Rank['kriteria']); ?>
                                <tr valign="middle">
                                    <th rowspan="2" >Alternatif</th>
                                    <th colspan="<?= $jmlKriteria ?>">Kriteria</th>
                                    <th rowspan="2" >Total</th>
                                </tr>
                                <tr class="kriteria" >
                                    <?php foreach($m_Rank['kriteria'] as $kriteria ){
                                        $namaKriteria = $kriteria['nama_kriteria'];
                                        echo "<th> $namaKriteria </th>";
                                    } ?>                               
                                </tr>
                            </thead>
                        <?php 
                        $delquery = "DELETE FROM hasil";
                        mysqli_query($konek, $delquery) or die(mysqli_error($konek));
                            
                            foreach($m_Rank['alternatif'] as $alt )
                            {
                                $x = 0;
                                $nama = $alt['nama'];
                        ?>
                            <tr>
                                <th><?= $alt['nama'] ?></th>                                
                                
                                <?php foreach($alt['nilai'] as $nilai ){                                    
                                    echo "<td> $nilai </td>";
                                    $x += $nilai;
                                }
                                ?>

                                <th><?= $x ?></th>

                                <?php                                

                                $query = "INSERT INTO hasil(nama, nilai) 
                                VALUES('$nama', '$x')";
                                mysqli_query($konek, $query) or die(mysqli_error($konek));
                                ?>

                            </tr>
                            <?php }?>
                        </table>
                    </div>
                </div>
             </div>
         </div>

         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Perangkingan</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3" id="table2"> 
                            <thead>    
                                <tr valign="middle">
                                    <th>Alternatif</th>
                                    <th>Hasil Perhitungan</th>
                                    <th>Rank</th>
                                </tr>
                            </thead>

                            <tbody>
            <?php

            $no = 1;
            $sql = $konek->query("SELECT * from hasil order by nilai desc");
            while ($data = $sql->fetch_assoc()) {
            ?>
              <tr>                
                <td><?php echo $data['nama'] ?></td>
                <td><?php echo $data['nilai'] ?></td>
                <td><?php echo $no++; ?></td>
              </tr>
            <?php } ?>
          </tbody>                            
                        
                        </table>
                    </div>
                </div>
             </div>
         </div>

         <div class="row mt-3">
             <div class="col-12">
                <div class='card'>

                </div>

             </div>
         </div>
        </div>
    </div>


  
    
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
  </body>
</html>