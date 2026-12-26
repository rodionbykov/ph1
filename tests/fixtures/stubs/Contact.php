<?php
namespace TestFixtures\Stubs;
final class Contact {
 private string $firstName=''; private string $lastName='';
 private mixed $dateCreated=null; private Address $address;
 public function __construct(){ $this->address=new Address(); }
 public function getFirstName(): string{return $this->firstName;} public function setFirstName(string $v):void{$this->firstName=$v;}
 public function getLastName(): string{return $this->lastName;} public function setLastName(string $v):void{$this->lastName=$v;}
 public function getDateCreated(): mixed{return $this->dateCreated;} public function setDateCreated(mixed $v):void{$this->dateCreated=$v;}
 public function getAddress(): Address{return $this->address;} public function setAddress(Address $v):void{$this->address=$v;}
}
