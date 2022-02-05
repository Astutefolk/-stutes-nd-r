<?php

require_once('db.php');
session_start();

class Server
{

    public $db;

    public function __construct()
    {
        $db = new dbConnect();
        $this->db = $db->getDb();
    }

    public function login(String $email, String $password)
    {
        $query = $this->db->prepare("SELECT * FROM users WHERE email = ? AND password = ? LIMIT 1");
        $query->bind_param('ss', $email, $password);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows > 0) {
            $data = [];
            foreach ($result as $res) {
                $data = $res;
            }
            $_SESSION['loggedIn'] = true;
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['name'] = $data['name'];

            return true;
        } else {
            return false;
        }
    }

    public function register(String $name, String $country, String $email, String $password)
    {

        $ipaddr = "";

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ipaddr = $_SERVER['HTTP_CLIENT_IP'];
        }
        //whether ip is from the proxy  
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipaddr = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        //whether ip is from the remote address  
        else {
            $ipaddr = $_SERVER['REMOTE_ADDR'];
        }


        $query = $this->db->prepare("INSERT INTO users (name, country, email, password, prof, verified, ip, apiKey, apiSecret, appId, balance, url_balance, email_balance, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $z = 0;
        $balance = 0;
        $url_balance = 0;
        $email_balance = 0;
        $date = date('Y-m-d');
        $prof = "";
        $apiKey = "";
        $apiSecret = "";
        $appId = "";
        $query->bind_param('ssssssssssssss', $name, $country, $email, $password, $prof, $z, $ipaddr, $apiKey, $apiSecret, $appId, $balance, $url_balance, $email_balance, $date);
        return $query->execute();
    }

    public function checkEmail(String $email)
    {
        $query = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $query->bind_param('s', $email);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows > 0) {
            return true;
        } else {
            return false;
        }
    }
public function setVerificationToken($email, $token) {
  $query = $this->db->prepare("UPDATE users SET token = ? WHERE email = ?");
  $query->bind_param('ss', $token, $email);
  $query->execute();
}



public function verifyEmail($email, $token) {
  $query = $this->db->prepare("SELECT * FROM users WHERE email = ? AND token = ?");
  $query->bind_param('ss', $email, $token);
  $query->execute();
  $result = $query->get_result();

  if ($result->num_rows === 1) {
    $query = $this->db->prepare("UPDATE users SET verified = 2, token = NULL WHERE email = ?");
    $query->bind_param('s', $email);
    $query->execute();
    return true;
  } else {
    return false;
  }
}

    public function uploadProf(int $user_id, $image, $ipaddr)
    {
        $target = "profs/" . basename($image);

        $query =  $this->db->prepare("UPDATE users SET prof = ?, ip = ? WHERE id = ?");
        $query->bind_param('sss', $image, $ipaddr, $user_id);
        $query->execute();

        if (move_uploaded_file($_FILES['prof']['tmp_name'], $target)) {
            return true;
        } else {
            return false;
        }
    }

    public function getUser()
    {
        $user_id = $_SESSION['user_id'];
        $query = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $query->bind_param('s', $user_id);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows > 0) {
            $data = [];
            foreach ($result as $res) {
                $data = $res;
            }
            return $data;
        } else {
            return 'Error fetching user';
        }
    }

    public function removeCredit($user_id, $value)
    {
        $query =  $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $query->bind_param('s', $user_id);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows > 0) {
            foreach ($result as $row) {
                $bal = floatval($row['balance']) - round($value);
                // echo $bal;
                if ($row['verified'] == 1) {
                    $update = $this->db->prepare("UPDATE users SET balance = $bal WHERE id = ?");
                    $update->bind_param('s', $user_id);
                    $update->execute();
                    return true;
                } else if ($row['verified'] == 0) {
                    $update = $this->db->prepare("UPDATE users SET balance = $bal WHERE id =?");
                    $update->bind_param('s', $user_id);
                    $update->execute();
                    return true;
                }
            }
        } else {
            return 'Error adding value';
        }
    }

    public function removeURLCredit($user_id, $value)
    {
        $query =  $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $query->bind_param('s', $user_id);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows > 0) {
            foreach ($result as $row) {
                $bal = floatval($row['url_balance']) - round($value);
                // echo $bal;
                if ($row['verified'] == 1) {
                    $update = $this->db->prepare("UPDATE users SET url_balance = $bal WHERE id = ?");
                    $update->bind_param('s', $user_id);
                    $update->execute();
                    return true;
                } else if ($row['verified'] == 0) {
                    $update = $this->db->prepare("UPDATE users SET url_balance = $bal WHERE id =?");
                    $update->bind_param('s', $user_id);
                    $update->execute();
                    return true;
                }
            }
        } else {
            return 'Error adding value';
        }
    }

    public function removeEmailCredit($user_id, $value)
    {
        $query =  $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $query->bind_param('s', $user_id);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows > 0) {
            foreach ($result as $row) {
                $bal = floatval($row['email_balance']) - round($value);
                // echo $bal;
                if ($row['verified'] == 1) {
                    $update = $this->db->prepare("UPDATE users SET email_balance = $bal WHERE id = ?");
                    $update->bind_param('s', $user_id);
                    $update->execute();
                    return true;
                } else if ($row['verified'] == 0) {
                    $update = $this->db->prepare("UPDATE users SET email_balance = $bal WHERE id =?");
                    $update->bind_param('s', $user_id);
                    $update->execute();
                    return true;
                }
            }
        } else {
            return 'Error adding value';
        }
    }

    public function shortenURL($url)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.apilayer.com/short_url/hash",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: text/plain",
                "apikey: dLBhzpxwPP9fdWIJoHYGqWzCFg3yGRa1"
            ),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $url
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);
        if (!empty($res->short_url)) {
            $this->removeURLCredit($_SESSION['id'], 1);
            $query = $this->db->prepare("INSERT INTO shorten (url, user_id) VALUES (?,?)");
            $query->bind_param('ss', $res->short_url, $_SESSION['user_id']);
            return $query->execute();
        }
    }

    public function validateNumber($number, $amount)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.apilayer.com/number_verification/validate?number=" . $number,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: text/plain",
                "apikey: dLBhzpxwPP9fdWIJoHYGqWzCFg3yGRa1"
            ),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $zip = new ZipArchive();

        $filename = "numbers.zip";



        $myfile = fopen($number . ".txt", "w") or die("Unable to open file!");
        $txt = $response;
        fwrite($myfile, $txt);
        fclose($myfile);

        if ($zip->open($filename, ZipArchive::CREATE) !== TRUE) {
            exit("cannot open <$filename>\n");
        }

        $zip->addFile($number . ".txt");

        $zip->close();

        header('Content-Type: application/download');
        header("Content-Disposition: attachment; filename='numbers.zip'");
        header("Content-Length: " . filesize('numbers.zip'));

        $this->removeEmailCredit($_SESSION['id'], $amount);
    }
}
