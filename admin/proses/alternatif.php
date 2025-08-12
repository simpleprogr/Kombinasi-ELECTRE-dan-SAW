<?php 
ob_start();
include('../../config/koneksi.php');
include('../../config/function.php');

if(isset($_POST['action']) && $_POST['action'] == 'input' )
{
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $umur = $_POST['umur'];       
    $id_kriteria = $_POST['id_kriteria'];
    $bobot = $_POST['bobot'];

    $query = "INSERT INTO alternatif(nama, jenis_kelamin, umur)
                 VALUES('$nama', '$jenis_kelamin', '$umur')";

    $insert = mysqli_query($konek, $query) or die(mysqli_error($konek));

    $alternatif = mysqli_query($konek, "SELECT id_alternatif FROM alternatif ORDER BY id_alternatif DESC limit 1");
    $alt = mysqli_fetch_assoc($alternatif); $lastIdAlternatif = $alt['id_alternatif'];    

    foreach($id_kriteria as $index=>$id )    
    {   $nilai = $bobot[$index];
        $qInsertNilai =  "INSERT INTO nilai_kriteria(id_kriteria, id_alternatif, nilai) VALUES('$id', '$lastIdAlternatif','$nilai')";
        mysqli_query($konek, $qInsertNilai);
    }

    header("Location: ../alternatif.php?success=1");  
}
elseif(isset($_POST['action']) && $_POST['action'] == 'update')
{
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $umur = $_POST['umur'];        
    $id_kriteria = $_POST['id_kriteria'];
    $bobot = $_POST['bobot'];
    $id_nilai = $_POST['id_nilai'];
    
    $idAlternatif = $_POST['id_alternatif'];
    // $desc = $_POST['deskripsi'];
    // $seri = $_POST['seri'];
    // // $jns_produk = $_POST['jns_produk'];
    // $id_merk = $_POST['merk'];
    // $bobot = $_POST['bobot'];
    // $id_nilai = $_POST['id_nilai'];
    

    $qGetAlternatif = mysqli_query($konek,"SELECT * FROM alternatif WHERE id_alternatif='$idAlternatif' ");
    $alt = mysqli_fetch_assoc($qGetAlternatif);     

    $query = "UPDATE alternatif SET nama='$nama',
                                    jenis_kelamin='$jenis_kelamin',
                                    umur='$umur' WHERE id_alternatif='$idAlternatif' ";

    $insert = mysqli_query($konek, $query) or die(mysqli_error($konek));

    // foreach($id_kriteria as $index=>$id )    
    // {   $nilai = $bobot[$index];
    //     $qInsertNilai =  "INSERT INTO nilai_kriteria_kamera(id_kriteria, id_alternatif, nilai) VALUES('$id', '$lastIdAlternatif','$nilai')";
    //     mysqli_query($konek, $qInsertNilai);
    // }

    foreach($id_nilai as $index=>$id )    
    {   
        $nilai = $bobot[$index];
        $cekIdNilai = "SELECT * FROM nilai_kriteria where id_nilai='$id' ";
        $qCek = mysqli_query($konek, $cekIdNilai); $cek = mysqli_num_rows($qCek);

        if($cek > 0 )
        {
            $qInsertNilai =  "UPDATE nilai_kriteria SET nilai='$nilai' WHERE id_nilai = '$id' ";
            mysqli_query($konek, $qInsertNilai);
        }else{
            $idKriteria = $_POST['id_kriteria'][$index];
            echo $qInsertNilai =  "INSERT nilai_kriteria (nilai, id_kriteria, id_alternatif) VALUES('$nilai','$idKriteria','$idAlternatif') ";
            mysqli_query($konek, $qInsertNilai);
        } 
    }

    header("Location: ../alternatif.php?success=2");  

}
elseif(isset($_GET['action']) && $_GET['action'] == 'delete')
{
    $idAlternatif = $_GET['id'];
    $deleteAlternatif = mysqli_query($konek, "DELETE FROM alternatif WHERE id_alternatif='$idAlternatif' ");

    header("Location: ../alternatif.php?success=3");  
}


?>