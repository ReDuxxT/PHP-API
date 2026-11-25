create database school;

use school;

create table students(
  id int auto_increment primary key,
  name varchar(100) not null ,
  email varchar(100) not null  unique
  
);