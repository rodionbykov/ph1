<?php
namespace TestFixtures\Stubs;
final class Address {
 private string $line1='';
 private string $line2='';
 private string $zipCode='';
 public function getLine1(): string{return $this->line1;} public function setLine1(string $v):void{$this->line1=$v;}
 public function getLine2(): string{return $this->line2;} public function setLine2(string $v):void{$this->line2=$v;}
 public function getZipCode(): string{return $this->zipCode;} public function setZipCode(string $v):void{$this->zipCode=$v;}
}
