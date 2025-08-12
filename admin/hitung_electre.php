<?php 
include('../config/koneksi.php');

include('../config/function.php');
include('proses/electre.php');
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
$CD_DD = $electre->hitungCDdanDD($m_V);
$dominan_CCnDD = $electre->dominan_CDDD($CD_DD, $electre->getAllAlternatif());
$aggregat_dominan = $electre->aggregateDominan($dominan_CCnDD);
$rank = $electre->ranking($aggregat_dominan);
$m_Saw = $electre->matrixVsaw($m_X);
$m_Rank = $electre->matrixRank($m_Saw, $_POST['nilaiKriteria']);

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
        .hidden {
            display: none;
        }

        .show-btn {
            position: absolute;
            bottom: 10px;
            left: 10px;
        }

    </style>

  </head>
  <body>
    
    <!-- <div class="container"> -->

   <?php include('navbar.php'); ?> 
      
    <div class="container"> 
        <nav aria-label="breadcrumb" >
            <ol class="breadcrumb" style="background-color: unset;">
                <li class="breadcrumb-item active" aria-current="page"><?php echo 'Hasil Perhitungan ';  ?></li>
            </ol>
        </nav>       
        
    <div class="row mt-3" id="alternatif-table">
    <div class="col-12">
        <div class='card'>
            <div class='card-header'><b>Alternatif</b></div>
            <div class="card-body">
                <table class="table table-bordered table-striped mt-3"> 
                    <thead>
                        <?php 
                            $jmlKriteria = count($m_X['kriteria']); 
                        ?>
                        <tr valign="middle">
                            <th valign="middle" rowspan="2">Alternatif</th>
                            <th valign="middle" colspan="<?= $jmlKriteria ?>">Kriteria</th>
                        </tr>
                        <tr valign="middle" class='kriteria'>
                            <?php 
                                foreach($m_X['kriteria'] as $kriteria) {
                                    $namaKriteria = $kriteria['nama_kriteria'];
                                    echo "<th>$namaKriteria</th>";
                                }
                            ?>                               
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            foreach($m_X['alternatif'] as $alt) {
                        ?>
                            <tr>
                                <th><?= $alt['nama'] ?></th>
                                
                                <?php 
                                    foreach($alt['nilai'] as $index => $nilai) {
                                        // Get the kriteria id for conversion
                                        $kriteriaId = $m_X['kriteria'][$index]['id_kriteria'];
                                        
                                        // Convert the value to a string description
                                        $nilaiDeskripsi = getNilaiDeskripsi($kriteriaId, $nilai);
                                        
                                        echo "<td>$nilaiDeskripsi</td>";
                                    }
                                ?>

                            </tr>
                        <?php 
                            }
                        ?>
                    </tbody>
                </table>
                <button class="btn btn-primary show-button" onclick="showTable('matriks-keputusan')">Tampilkan Matriks Keputusan</button>
            </div>
        </div>
    </div>
</div>

<?php
// Function to convert nilai to string description based on kriteria id
function getNilaiDeskripsi($kriteriaId, $nilai) {
    $deskripsi = '';
    
    switch ($kriteriaId) {
        case 8:
            if ($nilai == 1) {
                $deskripsi = 'Sangat Buruk';
            } elseif ($nilai == 2) {
                $deskripsi = 'Buruk';
            } elseif ($nilai == 3) {
                $deskripsi = 'Cukup Baik';
            } elseif ($nilai == 4) {
                $deskripsi = 'Baik';
            } else {
                $deskripsi = 'Sangat Baik';
            }
            break;
        case 7:
            if ($nilai == 1) {
                $deskripsi = '5 Orang';
            } elseif ($nilai == 2) {
                $deskripsi = '4 Orang';
            } elseif ($nilai == 3) {
                $deskripsi = '3 Orang';
            } elseif ($nilai == 4) {
                $deskripsi = '2 Orang';
            } else {
                $deskripsi = '1 Orang';
            }
            break;
        case 6:
            if ($nilai == 1) {
                $deskripsi = 'Rp. 500.000 - Rp. 1.000.000';
            } elseif ($nilai == 2) {
                $deskripsi = 'Rp. 1.000.000 - Rp. 1.500.000';
            } elseif ($nilai == 3) {
                $deskripsi = 'Rp. 1.500.000 - Rp. 2.000.000';
            } elseif ($nilai == 4) {
                $deskripsi = 'Rp. 2.000.000 - Rp. 2.500.000';
            } else {
                $deskripsi = 'Rp. 2.500.000 - Rp. 3.000.000';
            }
            break;
        case 9:
            if ($nilai == 1) {
                $deskripsi = 'Sangat Kurang';
            } elseif ($nilai == 2) {
                $deskripsi = 'Kurang';
            } elseif ($nilai == 3) {
                $deskripsi = 'Cukup Baik';
            } elseif ($nilai == 4) {
                $deskripsi = 'Baik';
            } else {
                $deskripsi = 'Sangat Baik';
            }
            break;
        default:
            $deskripsi = 'Undefined';
            break;
    }
    
    return $deskripsi;
}
?>

             
         <div class="row mt-3 hidden" id="matriks-keputusan">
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
                        <button class="btn btn-primary show-button" onclick="showTable('bobot-kriteria')">Tampilkan Bobot Kriteria</button>  
                    </div>
                </div>
             </div>
         </div>          

         <div class="row mt-3 hidden" id="bobot-kriteria">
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
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-normalisasi-r')">Matriks Normalisasi (R) Electre</button>
                    </div>
                </div>
             </div>
         </div>            

         <div class="row mt-3 hidden" id="matriks-normalisasi-r">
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
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-normalisasi-v')">Tampilkan Matriks Normalisasi Terbobot (V) Electre</button>
                    </div>
                </div>
             </div>
         </div>   
         
         <div class="row mt-3 hidden" id="matriks-normalisasi-v">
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
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-concordance')">Tampilkan Matriks Concordance</button>
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="matriks-concordance">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Concordance</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3"> 
                        
                            <?php 
                                foreach($CD_DD as $index => &$baris)
                                {
                                    echo "<tr>";
                                        foreach($baris as $indexKlm => $kolom )
                                        {
                                            echo "<td>";
                                            if(is_array($kolom))
                                            {
                                                echo $kolom['nilaiCD'];
                                            }else{
                                                echo "--";
                                            }
                                            echo "</td>";
                                        }
                                    echo "</tr>";
                                }
                            ?>

                        </table>
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-discordance')">Tampilkan Matriks Discordance</button>
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="matriks-discordance">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Discordance</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3"> 
                        
                            <?php 
                                foreach($CD_DD as $index => &$baris)
                                {
                                    echo "<tr>";
                                        foreach($baris as $indexKlm => $kolom )
                                        {
                                            echo "<td>";
                                            if(is_array($kolom))
                                            {
                                                echo $kolom['nilaiDD'];
                                            }else{
                                                echo "--";
                                            }
                                            echo "</td>";
                                        }
                                    echo "</tr>";
                                }
                            ?>

                        </table>
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-concordance-dominan')">Tampilkan Matriks Concordance Dominan</button>
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="matriks-concordance-dominan">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Concordance Dominan</b></div>
                    <div class="card-body">
                        <h6>Threshold: <?= $dominan_CCnDD['thresholdCD'] ?>  </h6>
                        <table class="table table-bordered table-striped mt-3"> 
                        
                            <?php 
                                foreach($dominan_CCnDD['cd'] as $index => &$baris)
                                {
                                    echo "<tr>";
                                        foreach($baris as $indexKlm => $kolom )
                                        {
                                            echo "<td>";
                                            if($index != $indexKlm)
                                            {
                                                echo $kolom;
                                            }else{
                                                echo "--";
                                            }
                                            echo "</td>";
                                        }
                                    echo "</tr>";
                                }
                            ?>

                        </table>
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-discordance-dominan')">Tampilkan Matriks Discordance Dominan</button>
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="matriks-discordance-dominan">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Discordance Dominan</b></div>
                    <div class="card-body">
                        <h6>Threshold: <?= $dominan_CCnDD['thresholdDD'] ?>  </h6>
                        <table class="table table-bordered table-striped mt-3"> 
                        
                            <?php 
                                foreach($dominan_CCnDD['dd'] as $index => &$baris)
                                {
                                    echo "<tr>";
                                        foreach($baris as $indexKlm => $kolom )
                                        {
                                            echo "<td>";
                                            if($index != $indexKlm)
                                            {
                                                echo $kolom;
                                            }else{
                                                echo "--";
                                            }
                                            echo "</td>";
                                        }
                                    echo "</tr>";
                                }
                            ?>

                        </table>
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-agregat-dominan')">Tampilkan Matriks Agregat Dominan</button>     
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="matriks-agregat-dominan">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Agregat Dominan</b></div>
                    <div class="card-body">
                        
                        <table class="table table-bordered table-striped mt-3">                                                 
                            <thead>    
                                <?php $jmlKriteria = count($m_V['alternatif']); ?>
                                <tr valign="middle">
                                    <th colspan="<?= $jmlKriteria ?>" >Matriks Dominan</th>
                                    <th >Jumlah</th>
                                </tr>                            
                            </thead>
                            <?php 
                                foreach($aggregat_dominan as $index => &$baris)
                                {                                       
                                    echo "<tr>";                                                                               
                                        foreach($baris as $indexKlm => $kolom )
                                        { ?>                                                                                                                                
                                            <td <?php echo ($indexKlm == 'jml')? "style='border-left: 2px solid;' ": '';  ?> >
                                                    <?php echo $kolom;  ?>                                                   
                                            </td>
                                    <?php }
                                    echo "</tr>";
                                }
                            ?>

                        </table>
                        <button class="btn btn-primary show-button" onclick="showTable('matriks-normalisasi-saw')">Tampilkan Matriks Normalisasi SAW</button>
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="matriks-normalisasi-saw">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Matriks Normalisasi SAW</b></div>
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
                        <button class="btn btn-primary show-button" onclick="showTable('penjumlahan-matriks-normalisasi-saw')">Tampilkan Penjumlahan Matriks Normalisasi SAW</button>
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="penjumlahan-matriks-normalisasi-saw">
             <div class="col-12">
                <div class='card'>
                    <div class='card-header'><b>Penjumlahan Matriks Normalisasi SAW</b></div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped mt-3" id="table1"> 
                            <thead>    
                                <?php $jmlKriteria = count($m_Rank['kriteria']); ?>
                                <tr valign="middle">
                                    <th rowspan="2" >Alternatif</th>
                                    <th colspan="<?= $jmlKriteria ?>">Kriteria</th>
                                    <th rowspan="2" >Total</th>
                                    <th rowspan="2">Agregat Dominan</th>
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
                        $rankArray = [];
                    foreach ($rank as $rankItem) {
                        $rankArray[$rankItem['nama_alternatif']] = $rankItem['jml'];
                    }
                            
                            foreach($m_Rank['alternatif'] as $alt )
                            {
                                $x = 0;
                                $y = 0;
                                $nama = $alt['nama'];
                                $totalDomain = isset($rankArray[$nama]) ? $rankArray[$nama] : '--'; // Fetch domain value
                        ?>
                            <tr>
                                <th><?= $alt['nama'] ?></th>                                
                                
                                <?php foreach($alt['nilai'] as $nilai ){                                    
                                    echo "<td> $nilai </td>";
                                    $x += $nilai;
                                }
                                ?>

                                <th><?= $x ?></th>
                                <th><?= $totalDomain ?></th>                                

                                <?php                                
                                $y = $x + $totalDomain;
                                $query = "INSERT INTO hasil(nama, nilai) 
                                VALUES('$nama', '$y')";
                                mysqli_query($konek, $query) or die(mysqli_error($konek));
                                ?>

                            </tr>
                            <?php }?>
                        </table>
                        <button class="btn btn-primary show-button" onclick="showTable('perangkingan')">Tampilkan Perangkingan</button>
                    </div>
                </div>
             </div>
         </div>         

         <div class="row mt-3 hidden" id="perangkingan">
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
    <script>
    function showTable(tableId) {
        // Hide all tables
        var tables = document.querySelectorAll('.row');
        tables.forEach(function(table) {
            table.classList.add('hidden');
        });

        // Show the selected table
        var selectedTable = document.getElementById(tableId);
        if (selectedTable) {
            selectedTable.classList.remove('hidden');
        }

        // Hide the current button and show the next button
        var currentButton = document.querySelector('.show-button');
        if (currentButton) {
            currentButton.classList.add('hidden');
        }
        
        // Show the next button
        var nextButton = document.querySelector(`button[onclick*="${tableId}"]`);
        if (nextButton && tableId !== 'perangkingan') {
            var nextTableId = getNextTableId(tableId);
            if (nextTableId) {
                nextButton.classList.remove('hidden');
                nextButton.setAttribute('onclick', `showTable('${nextTableId}')`);
            }
        }
    }

    function getNextTableId(currentId) {
        var tableIds = [
            'matriks-keputusan',
            'bobot-kriteria',
            'matriks-normalisasi-r',
            'matriks-normalisasi-v',
            'matriks-concordance',
            'matriks-discordance',
            'matriks-concordance-dominan',
            'matriks-discordance-dominan',
            'matriks-agregat-dominan',
            'matriks-normalisasi-saw',
            'penjumlahan-matriks-normalisasi-saw',
            'perangkingan'
        ];
        var currentIndex = tableIds.indexOf(currentId);
        return tableIds[currentIndex + 1] || null;
    }
  </script>
  </body>
</html>