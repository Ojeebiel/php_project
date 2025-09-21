<?php
include '../model/users.class.php';

function getUsersPerGender($gender)//male
{
	$user   = new User();
    $result = $user->getUsersPerGenderClass($gender);//4
    if($result)
    {
       return $result;//4
    }
} 

function getUsersPerPrevileges($previleges)//male
{
	$user1   = new User();
    $result1 = $user1->getUsersPerPrevilegesClass($previleges);//4
    if($result1)
    {
       return $result1;//4
    }
} 

// function getUsersAddress($address)//male
// {
// 	$user1   = new User();
//     $result1 = $user1->getUsersAddress($address);//4
//     if($result1)
//     {
//        return $result1;//4
//     }
// } 

function getAllAddressCounts() {
    $user = new User();
    return $user->getAllAddressesCount(); // [['address_barangay' => 'Tangub', 'total' => 4], ...]
}

