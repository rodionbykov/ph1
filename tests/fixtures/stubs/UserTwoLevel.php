<?php
namespace TestFixtures\Stubs;
final class UserTwoLevel {
 private string $username=''; private bool $isActive=true; private Contact $contact;
 public function __construct(){ $this->contact=new Contact(); }
 public function getUserName():string{return $this->username;} public function setUserName(string $v):void{$this->username=$v;}
 public function getIsActive():bool{return $this->isActive;} public function setIsActive(bool $v):void{$this->isActive=$v;}
 public function getContact():Contact{return $this->contact;} public function setContact(Contact $v):void{$this->contact=$v;}
}
