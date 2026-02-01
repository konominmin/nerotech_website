<?php
include('dbconnect.php');
// create Admin table
// $admintb= "CREATE TABLE Staff (
//     StaffID varchar(10) PRIMARY KEY,
//     profile Text Not Null,
//     Username Varchar(50) NOT NULL,
//     email Varchar (100) NOT NULL UNIQUE,
//     Phonenumber Varchar (20) Not null,
//     role ENUM ('Manager', 'Assitant Manager', 'Sale Leader', 'Technical Leader','Sale Staff','Technical Staff','Intenship','Unrole'),
//     password Varchar(255) Not Null,
//     address Varchar (255) not null
// )";
// $query=mysqli_query($connect,$admintb);
// if ($query)
// {
//     echo "<script>window.alert('Admin Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// create Item Type table
// $Itemtypetb= "CREATE TABLE itemtype (
//     ItemtypeId varchar(10) PRIMARY KEY,
//     ItemType Varchar(50) NOT NULL UNIQUE,
//     Description Varchar (100) NOT NULL 
// )";
// $query=mysqli_query($connect,$Itemtypetb);
// if ($query)
// {
//     echo "<script>window.alert('ItemType Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// $Itemtb= "CREATE TABLE item (
//     ItemId VARCHAR(10) PRIMARY KEY,
//     ItemtypeId varchar(10),
//     Name VARCHAR(200) NOT NULL UNIQUE,
//     Itemimage TEXT NOT NULL,
//     Brand VARCHAR(50) NOT NULL,
//     CoreAndThread VARCHAR(10),
//     CachSize VARCHAR(10),
//     Basespeed VARCHAR(50),
//     Boostspeed VARCHAR(50),
//     IntegratedGraphric ENUM('Yes', 'NO'),
//     MemorySize INT,
//     MemoryType VARCHAR(20),
//     PCIeVersion VARCHAR(30),
//     Busspeed INT,
//     StorageType ENUM('SSD', 'HDD', 'NVMeSSD'),
//     Capacity INT,
//     ReadSpeed INT,
//     Writespeed INT,
//     Wattage INT,
//     Erating VARCHAR(50),
//     Module ENUM('Fully-Modular', 'Semi-Modular', 'Non-Modular'),
//     SocketType VARCHAR(30),
//     FormFactor VARCHAR(20),
//     RAMSlots INT,
//     PCIeSlots VARCHAR(200),
//     ScreenSize FLOAT,
//     RemainingItems INT,
//     Price DECIMAL,
//     Description TEXT NOT NULL,
//     FOREIGN KEY (ItemtypeId) REFERENCES itemtype(ItemtypeId) 
// )";

// $query=mysqli_query($connect, $Itemtb);
// if ($query) {
//     echo "<script>window.alert('Item Table Success')</script>";
// } else {
//     echo "<p>Error in Statement: " . mysqli_error($connect) . "</p>";
// }
// Prebuilding
// $prebuildtb= "CREATE TABLE Prebuild (
//     PrebuildID varchar(10) PRIMARY KEY,
//     Image Text Not Null,
//     Name Varchar(50) NOT NULL,
//     Description Text NOT NULL
// )";
// $query=mysqli_query($connect,$prebuildtb);
// if ($query)
// {
//     echo "<script>window.alert('Prebuild Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// PrebuildDetail
    // $prebuildtb= "CREATE TABLE Prebuilddetail (
    //     PrebuildID varchar(10) Not Null,
    //     ItemId VARCHAR(10) Not Null,
    //     quantity INT,
    //     TotalPrice Decimal, 
    //     PRIMARY KEY (PrebuildID, ItemId),
    // FOREIGN KEY  (PrebuildID) REFERENCES Prebuild(PrebuildID),
    //     FOREIGN KEY (ItemId) REFERENCES item(ItemId)
    // )";
    // $query=mysqli_query($connect,$prebuildtb);
    // if ($query)
    // {
    //     echo "<script>window.alert('PrebuildDetail Table Success')</script>";
    // }
    // else
    // {
    //     echo "<p>Error in Statement </p>";
    // }
// Supplier

// $suppliertb= "CREATE TABLE Supplier (
//     SupplierID varchar(10) PRIMARY KEY,
//     Suppliername Varchar(50) NOT NULL,
//     email Varchar (100) NOT NULL UNIQUE,
//     Phonenumber Varchar (20) Not null,
//     Companyname Varchar (50) Not null,
//     Description Varchar (255) not null,
//     address Varchar (255) not null
// )";
// $query=mysqli_query($connect,$suppliertb);
// if ($query)
// {
//     echo "<script>window.alert('Supplier     Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// resupply
// $resupplytb= "CREATE TABLE Resupplyed (
//     ResupplyID varchar(10) PRIMARY KEY,
//     SupplierID varchar(10),
//     StaffID varchar(10),
//     Description Varchar(255) NOT NULL,
//     status ENUM('Pending', 'Done'),
//     date DATE NOT NULL,
//     TotalPrice Decimal not null,
//    foreign key (SupplierID) references Supplier(SupplierID),
//     foreign key (StaffID) references Staff(StaffID)
// )";
// $query=mysqli_query($connect,$resupplytb);
// if ($query)
// {
//     echo "<script>window.alert('Resupply Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// resupplydetail
// $prebuildtb= "CREATE TABLE resupplyetail (
//     ResupplyID varchar(10) Not Null,
//     ItemId VARCHAR(10) Not Null,
//     quantity INT,
//     Price Decimal, 
//     PRIMARY KEY (ResupplyID, ItemId),
//     FOREIGN KEY (ItemId) REFERENCES item(ItemId),
//     FOREIGN KEY (ResupplyID) REFERENCES Resupplyed(ResupplyID)
// )";
// $query=mysqli_query($connect,$prebuildtb);
// if ($query)
// {
//     echo "<script>window.alert('Resupply Detail Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// customer
// $admintb= "CREATE TABLE Customer (
//     CustomerID varchar(10) PRIMARY KEY,
//     profile Text Not Null,
//     Username Varchar(50) NOT NULL,
//     email Varchar (100) NOT NULL UNIQUE,
//     Phonenumber Varchar (20) Not null UNIQUE,
//     password Text Not Null              
// )";
// $query=mysqli_query($connect,$admintb);
// if ($query)
// {
//     echo "<script>window.alert('Customer Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// $ordertb = "CREATE TABLE `order` (
//     orderid varchar(10) PRIMARY KEY,
//     CustomerID varchar(10),
//     Address text not null,
//     totalprice decimal not null,
//     payment ENUM('Cash', 'Credit Card', 'Debit Card', 'Paypal'),
//     date date not null,
//     status ENUM('Pending', 'Done','delivering'),
//     deliverydate date,
//     deliverytype ENUM('free', 'paid') not null,
//     deliveryprice decimal,
//     FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID)             
// )";
// $query=mysqli_query($connect,$ordertb);
// if ($query)
// {
//     echo "<script>window.alert('Order Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
// rderdetail
// $orderdetailtb = "CREATE TABLE orderdetail (
//     orderid varchar(10) ,
//     itemid varchar(10),
//     PrebuildID varchar(10),
//     price decimal not null,
//     quantity int not null,
//     PRIMARY KEY (orderid, itemid),
//     foreign key (orderid) references `order`(orderid),
//     foreign key (itemid) references item(itemid),
//     foreign key (PrebuildID) references Prebuild(PrebuildID)    
// )";
// $query=mysqli_query($connect,$orderdetailtb);
// if ($query)
// {
//     echo "<script>window.alert('Orderdetail Table Success')</script>";
// }
// else
// {
//     echo "<p>Error in Statement </p>";
// }
$feedbacktb = "CREATE TABLE feedback (
    feedbackid varchar(10) PRIMARY KEY,
    CustomerID varchar(10),
    feedback text NOT NULL,
    date date NOT NULL,
    FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID)
)";
$query = mysqli_query($connect, $feedbacktb);
if ($query) {
    echo "<script>window.alert('Feedback Table Success')</script>";
} else {
    echo "<p>Error in Statement </p>";
}

?>