<?php 

    class User{

        private $conn;

        public function __construct() {
            $db = new Database();
            $this->conn = $db->connect();
        }

        
        function getUsersPerGenderClass($gender){
            $sql="SELECT count(user_id) FROM group7_a_accounts WHERE sex =:sex";	
            $q = $this->conn->prepare($sql);
            $q->execute(['sex' => $gender]);
            $genderTotal = $q->fetchColumn();
            return $genderTotal;
        }

        function getUsersPerPrevilegesClass($previleges){
            $sql="SELECT count(previleges) FROM group7_a_accounts WHERE previleges =:previleges";	
            $q = $this->conn->prepare($sql);
            $q->execute(['previleges' => $previleges]);
            $previlegesTotal = $q->fetchColumn();
            return $previlegesTotal;
        }

        public function getAllAddressesCount() {
            $sql = "SELECT address_barangay, COUNT(*) as total FROM group7_a_accounts GROUP BY address_barangay";
            $q = $this->conn->prepare($sql);
            $q->execute();
            return $q->fetchAll(PDO::FETCH_ASSOC); 
        }
    }

    function getUsersPerGender($gender){
        $user = new User();
        return $user->getUsersPerGenderClass($gender);
    } 

    function getUsersPerPrevileges($previleges){
        $user = new User();
        return $user->getUsersPerPrevilegesClass($previleges);
    } 

    function getAllAddressCounts() {
        $user = new User();
        return $user->getAllAddressesCount(); 
    }

    $addressCounts = getAllAddressCounts();
    $addressCounts = getAllAddressCounts();
    $maleCount = getUsersPerGender("Male");
    $femaleCount = getUsersPerGender("Female");
    $adminCount = getUsersPerPrevileges("admin");
    $userCount = getUsersPerPrevileges("user");

?>