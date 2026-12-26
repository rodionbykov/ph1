<?php
namespace TestFixtures\Stubs;
final class UserThreeLevel {
 private string $username=''; private bool $isActive=false; private Contact $contact;
 public function __construct(){ $this->contact=new Contact(); }
 public function getUserName():string{return $this->username;} public function setUserName(string $v):void{$this->username=$v;}
 public function getIsActive():bool{return $this->isActive;} public function setIsActive(bool $v):void{$this->isActive=$v;}
 public function getContact():Contact{return $this->contact;} public function setContact(Contact $v):void{$this->contact=$v;}
}
