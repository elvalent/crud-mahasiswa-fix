<?php
header('Content-Type: application/json');
include 'koneksi.php';
$action=$_GET['action']??'';

if($action == 'delete_dosen'){

    $id = $_POST['id'];

    mysqli_query($conn,
        "DELETE FROM dosen WHERE id='$id'");

    echo json_encode(['status'=>'success']);
    exit;
}
if($action == 'delete_jadwal'){

    $id = $_POST['id'];

    mysqli_query($conn,
        "DELETE FROM jadwal WHERE id='$id'");

    echo json_encode(['status'=>'success']);
    exit;
}
if($action == 'delete_matkul'){

    $id = $_POST['id'];

    $sql = "DELETE FROM matkul WHERE id='$id'";

    if(mysqli_query($conn,$sql)){
        echo json_encode(['status'=>'success']);
    }else{
        echo json_encode([
            'status'=>'error',
            'message'=>mysqli_error($conn)
        ]);
    }

    exit;
}
if($action == 'get_single_matkul'){

    $id = intval($_GET['id']);

    $query = mysqli_query($conn,
        "SELECT * FROM matkul WHERE id = $id");

    $data = mysqli_fetch_assoc($query);

    echo json_encode($data);
    exit;
}
if($action == 'list_dosen'){

    $query = mysqli_query($conn,"SELECT * FROM dosen ORDER BY id DESC");

    $data = [];

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

if($action == 'get_single_dosen'){

    $id = intval($_GET['id']);

    $query = mysqli_query($conn,
        "SELECT * FROM dosen WHERE id = $id");

    $data = mysqli_fetch_assoc($query);

    echo json_encode($data);
    exit;
}

if($action == 'save_dosen'){

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];

    if(empty($id)){
        $sql = "INSERT INTO dosen(nama,alamat)
                VALUES('$nama','$alamat')";
    }else{
        $sql = "UPDATE dosen
                SET nama='$nama',
                    alamat='$alamat'
                WHERE id='$id'";
    }

    mysqli_query($conn,$sql);

    echo json_encode(['status'=>'success']);
    exit;
}

if($action == 'delete_dosen'){

    $id = $_POST['id'];

    mysqli_query($conn,
        "DELETE FROM dosen WHERE id='$id'");

    echo json_encode(['status'=>'success']);
    exit;
}
if($action == 'list_jadwal'){

    $query = mysqli_query($conn,"
        SELECT
            jadwal.id,
            dosen.nama AS dosen,
            matkul.matkul,
            jadwal.waktu,
            jadwal.ruang
        FROM jadwal
        JOIN dosen
            ON jadwal.id_dosen = dosen.id
        JOIN matkul
            ON jadwal.id_matkul = matkul.id
        ORDER BY jadwal.id DESC
    ");

    $data = [];

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

if($action == 'get_single_jadwal'){

    $id = intval($_GET['id']);

    $query = mysqli_query($conn,
        "SELECT * FROM jadwal WHERE id = $id");

    $data = mysqli_fetch_assoc($query);

    echo json_encode($data);
    exit;
}

if($action == 'save_jadwal'){

    $id = $_POST['id'];
    $id_dosen = $_POST['id_dosen'];
    $id_matkul = $_POST['id_matkul'];
    $waktu = $_POST['waktu'];
    $ruang = $_POST['ruang'];

    if(empty($id)){
        $sql = "INSERT INTO jadwal
                (id_dosen,id_matkul,waktu,ruang)
                VALUES
                ('$id_dosen','$id_matkul','$waktu','$ruang')";
    }else{
        $sql = "UPDATE jadwal
                SET id_dosen='$id_dosen',
                    id_matkul='$id_matkul',
                    waktu='$waktu',
                    ruang='$ruang'
                WHERE id='$id'";
    }

    mysqli_query($conn,$sql);

    echo json_encode(['status'=>'success']);
    exit;
}

if($action == 'delete_jadwal'){

    $id = $_POST['id'];

    mysqli_query($conn,
        "DELETE FROM jadwal WHERE id='$id'");

    echo json_encode(['status'=>'success']);
    exit;
}
if($action == 'list_jadwal'){

    $sql = "
    SELECT
        jadwal.id,
        dosen.nama AS nama_dosen,
        matkul.matkul,
        matkul.sks,
        jadwal.waktu,
        jadwal.ruang
    FROM jadwal
    JOIN dosen
        ON jadwal.id_dosen = dosen.id
    JOIN matkul
        ON jadwal.id_matkul = matkul.id
    ";

    $query = mysqli_query($conn,$sql);

    $data = [];

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}
if($action == 'list_matkul'){

    $query = mysqli_query($conn,"SELECT * FROM matkul ORDER BY id DESC");

    $data = [];

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}
if($action == 'save_dosen'){

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];

    if(empty($id)){
        $sql = "INSERT INTO dosen(nama,alamat)
                VALUES('$nama','$alamat')";
    }else{
        $sql = "UPDATE dosen
                SET nama='$nama',
                    alamat='$alamat'
                WHERE id='$id'";
    }

    mysqli_query($conn,$sql);

    echo json_encode(['status'=>'success']);
    exit;
}
if($action == 'save_jadwal'){

    $id = $_POST['id'];
    $id_dosen = $_POST['id_dosen'];
    $id_matkul = $_POST['id_matkul'];
    $waktu = $_POST['waktu'];
    $ruang = $_POST['ruang'];

    if(empty($id)){

        $sql = "INSERT INTO jadwal
                (id_dosen,id_matkul,waktu,ruang)
                VALUES
                ('$id_dosen',
                 '$id_matkul',
                 '$waktu',
                 '$ruang')";

    }else{

        $sql = "UPDATE jadwal SET
                id_dosen='$id_dosen',
                id_matkul='$id_matkul',
                waktu='$waktu',
                ruang='$ruang'
                WHERE id='$id'";
    }

    mysqli_query($conn,$sql);

    echo json_encode(['status'=>'success']);
    exit;
}
if($action == 'save_matkul'){

    $id = $_POST['id'];
    $matkul = $_POST['matkul'];
    $sks = $_POST['sks'];

    if(empty($id)){
        $sql = "INSERT INTO matkul(matkul,sks)
                VALUES('$matkul','$sks')";
    }else{
        $sql = "UPDATE matkul
                SET matkul='$matkul',
                    sks='$sks'
                WHERE id='$id'";
    }

    if(mysqli_query($conn,$sql)){
        echo json_encode(['status'=>'success']);
    }else{
        echo json_encode([
            'status'=>'error',
            'message'=>mysqli_error($conn)
        ]);
    }

    exit;
}
if($action == 'list_dosen'){
    $query = mysqli_query($conn,"SELECT * FROM dosen");
    $data = [];

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}
?>