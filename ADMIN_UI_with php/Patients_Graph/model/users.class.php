<?php
class User{
	private $DB_SERVER='';
	private $DB_USERNAME='root';
	private $DB_PASSWORD='';
	private $DB_DATABASE='2300105_group7_a_web_application_database';
	private $conn;
	public function __construct(){
		$this->conn = new PDO("mysql:host=".$this->DB_SERVER.";dbname=".$this->DB_DATABASE,$this->DB_USERNAME,$this->DB_PASSWORD);
		
	}
	 
	function getUsersPerGenderClass($gender){
		$sql="SELECT count(user_id) FROM group7_a_accounts WHERE sex =:sex";	
		$q = $this->conn->prepare($sql);
		$q->execute(['sex' => $gender]);
		$genderTotal = $q->fetchColumn();
		return $genderTotal;//4
	}

	function getUsersPerPrevilegesClass($previleges){
		$sql="SELECT count(previleges) FROM group7_a_accounts WHERE previleges =:previleges";	
		$q = $this->conn->prepare($sql);
		$q->execute(['previleges' => $previleges]);
		$previlegesTotal = $q->fetchColumn();
		return $previlegesTotal;//4
	}

	// function getUsersAddress($address){
	// 	$sql="SELECT count(address_barangay) FROM group7_a_accounts WHERE address_barangay =:address_barangay";	
	// 	$q = $this->conn->prepare($sql);
	// 	$q->execute(['address_barangay' => $address]);
	// 	$addressTotal = $q->fetchColumn();
	// 	return $addressTotal;//4
	// }

	public function getAllAddressesCount() {
        $sql = "SELECT address_barangay, COUNT(*) as total FROM group7_a_accounts GROUP BY address_barangay";
        $q = $this->conn->prepare($sql);
        $q->execute();
        return $q->fetchAll(PDO::FETCH_ASSOC); // Returns an array of ['address_barangay' => ..., 'total' => ...]
    }





	
}
