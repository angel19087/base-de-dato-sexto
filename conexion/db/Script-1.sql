create database db_loginCen;
use db_loginCen;
create table alumos(
id int not null primary key auto_increment,
nombre nvarchar(100),
apellido nvarchar(100)
);
RENAME TABLE alumos TO alumnos;
ALTER TABLE alumnos
ADD COLUMN gmail VARCHAR(150),
ADD COLUMN contraseña VARCHAR(255),
ADD COLUMN telefono VARCHAR(20),
ADD COLUMN dni VARCHAR(20);
select * from alumnos;
