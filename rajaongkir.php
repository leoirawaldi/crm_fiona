<?php
error_reporting(1);
switch ($_GET['q']) {
    case 'kab':
        $curl = curl_init();
        $id = $_POST['id'];
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.rajaongkir.com/starter/city?province=" . $id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "key: 34f143966ee3988d1b7242eacc7a6b8a"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            $response =  json_decode($response, true);
            $data = $response['rajaongkir']['results'];
        }
        $list = "<option></option>";
        foreach ($data as $d) {
            $list .= "<option value='" . $d['city_id'] . "'>" . $d['type'] . ' ' . $d['city_name'] . "";
        }
        echo json_encode($list);
        break;

    case 'kurir':
        $jne = getService("jne");
        $pos = getService("pos");
        $tiki = getService("tiki");
        $destination = $_POST['destination'];
        $list = "<option></option>";
        $cost = "";
        if (count($jne) > 0) {
            foreach ($jne as $s) {
                $list .= '<option value="' . $s['cost'][0]['value'] . "-" . $s['service'] . '-jne">' . "JNE" . " " . $s['description'] . " (" . $s['service'] . ")" . '</option>';
            };
        }
        if (count($pos) > 0) {
            foreach ($pos as $s) {
                $list .= '<option value="' . $s['cost'][0]['value'] . "-" . $s['service'] . '-pos">' . "POS" . " " . $s['description'] . " (" . $s['service'] . ")" . '</option>';
            };
        }
        if (count($tiki) > 0) {
            foreach ($tiki as $s) {
                $list .= '<option value="' . $s['cost'][0]['value'] . "-" . $s['service'] . '-tiki">' . "TIKI" . " " . $s['description'] . " (" . $s['service'] . ")" . '</option>';
            };
        }
        echo json_encode($list);
        break;

    case 'namaprov':
        $id = $_POST['id'];
        $prov = getProvincesById($id);
        echo json_encode($prov);
        break;

    case 'namakab':
        $id = $_POST['id'];
        $kab = getCityById($id);
        echo json_encode($kab);
        break;
}


function getCityById($id)
{
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.rajaongkir.com/starter/city?id=" . $id,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "key: 34f143966ee3988d1b7242eacc7a6b8a"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        $response =  json_decode($response, true);
        return $response['rajaongkir']['results'];
    }
}

function getProvincesById($id)
{
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.rajaongkir.com/starter/province?id=" . $id,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "key: 34f143966ee3988d1b7242eacc7a6b8a"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        $response =  json_decode($response, true);
        return $response['rajaongkir']['results'];
    }
}

function getService($kurir)
{
    $origin = 15;
    $destination = $_POST['destination'];

    $weight =  $_POST['total_berat'];
    if ($weight < 1) {
        $w = 100;
    } elseif ($weight > 30000) {
        $w = 30000;
    } else {
        $w = $weight;
    }
    // foreach ($this->cart->contents() as $key) {
    //     $weight += ($key['weight'] * $key['qty']);
    // }

    // echo "origin=".$origin."&destination=".$destination."&weight=".$weight."&courier=".$kurir."";

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.rajaongkir.com/starter/cost",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => "origin=" . $origin . "&destination=" . $destination . "&weight=" . $w . "&courier=" . $kurir . "",
        CURLOPT_HTTPHEADER => array(
            "content-type: application/x-www-form-urlencoded",
            "key: 34f143966ee3988d1b7242eacc7a6b8a"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        return "cURL Error #:" . $err;
    } else {
        $response = json_decode($response, true);
        return $response['rajaongkir']['results'][0]['costs'];
    }
}
