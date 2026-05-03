// const student={
//     fullName : "princee bhingradiya",
//     age:20,
//     sgpa:8.0,
//     isPass:true
// }

// student["age"] = student["age"]+1;
// console.log(student["age"]);

// let text="";

// for(let i =0 ; i<5;i++)
// {
//     text +="the number is "+i+"<br>";
// }

// document.getElementById("demo").innerHTML = text;

// const person = {fname:"John", lname:"Doe", age:25}; 

// let txt = "";
// for (let x in person) {
//   txt += person[x] + " ";
// }

// let age = 20;
// let status = (age >= 18) ? 'Adult' : 'Minor';
// console.log(status);

// window.alert('helloooo');
// b=prompt("hiii");
// console.log(b);
// window.confirm("sometext");
// window.prompt("sometext","defaultText");

// c = window.prompt("Enter number::");
// if(c % 5 == 0)
// {
//     console.log("hii");
// }
// else{
//     console.log("hello");
// }

let arr = [1, 2, 3, 4];
let fruits = ["apple", "banana", "mango"];
console.log(fruits[0][0]); // apple


let str3 = "hello";
str3[0] = "H";
console.log(str3); // 'hello' (unchanged)

let arr1 = [1, 2, 3];
arr1[0] = 10;
arr1.push(25);
arr1.pop();
console.log(arr1); // [10, 2, 3]

let arr2 = [1, 2, 3];
console.log(arr2.toString()); // '1,2,3’

let a = [1, 2];
let b = [3, 4];
let c = a.concat(b);
console.log(c); 

let arr3 = [2, 3];
arr3.unshift(1);
console.log(arr3); // [1, 2, 3]

let arr4 = [1, 2, 3];
arr4.shift();
console.log(arr4); // [2, 3]

let arr5 = [0, 1, 2, 3];
let newArr = arr5.slice(1, 4);
console.log(newArr); //[1,2,3]

let arr6 = [1, 2, 3, 4];
arr6.splice(1, 2, 20, 30);
console.log(arr6); // [1, 20, 30, 4]

let str = "JavaScript";
console.log(str.length); // 10
console.log(str[0]); // J
console.log(str.toUpperCase()); 
console.log(str.toLowerCase());

let str2 = "  hello world  ";
console.log(str2.trim()); // 'hello world'

let str4 = "Hello";
let str5 = "World";
console.log(str4.concat(" ", str5)); 
// 'Hello World'

let str6 = "I like cats";
console.log(str6.replace("cats", "dogs")); 
// 'I like dogs'
console.log(str6.charAt(4)); 

let arr7 = ["Pune","Ahmedabad", "Mumbai"];
arr7.forEach((val,indx,arr7)=>{
    console.log(val.toUpperCase(),arr7);
})

let nums = [2, 3, 4];
nums.forEach((n) => {console.log(n);});
let calcSquare=(num)=>{console.log(num**2);}
nums.forEach(calcSquare);


