<?php
namespace TestFixtures\Stubs;
final class UserOneLevel {
 private string $username=''; private string $firstName=''; private string $lastName=''; private bool $isActive=false;
 public function getUserName():string{return $this->username;} public function setUserName(string $v):void{$this->username=$v;}
 public function getFirstName():string{return $this->firstName;} public function setFirstName(string $v):void{$this->firstName=$v;}
 public function getLastName():string{return $this->lastName;} public function setLastName(string $v):void{$this->lastName=$v;}
 public function getIsActive():bool{return $this->isActive;} public function setIsActive(bool $v):void{$this->isActive=$v;}
}
