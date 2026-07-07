let arr2 = [5, 10, 15, 22, 25];

// let doubleArr = arr2.map(
//     function double(x){
//         return x*2;
//     }

// );

let doubleArr = arr2.map(x => x/5);
console.log(doubleArr);

let numbers = [1,2,3,4,5,6];
let evenNum = numbers.filter(x => x%2==0);
console.log(evenNum);

let word = "This,is,a,sentence This This This This";
console.log(word.replaceAll("Hello", "Hi"));

console.log(word);
console.log(word.trim());
console.log(word.includes("o"));

let words = word.split("is");
console.log(words);

console.log(word.lastIndexOf("This"));
console.log(word.slice(5));

//to sort numbers in array
let temp = [5,1,2,115,26,53];
console.log(temp.sort((a,b)=>a-b));

let people = [
    {name: "A", age: 21},
    {name: "B", age: 16},
    {name: "C", age: 52}
];

let adult = people.filter(x => x.age>=18);
console.log(adult);

// Number 3
function abbreviation(name){
    let ans = "";
    let words = name.split(" ");
    for(let x of words){
        ans += x.charAt(0)+ ".";
    }
    return ans;
}
console.log(abbreviation("Mahmudul Hasan"));



//Summer 25 Que 1

let attempt = 0;
function checkStrength(){
    let score = 0;
    attempt++;
    let userPass = document.getElementById("password").value;
    // console.log(userPass);
    if(userPass.length < 6){
        document.getElementById("result").innerText 
        = "<b> Min. 6 characters required";
    }
    else{
        //length
        // +10 points per each two characters after 6 characters
        score += Math.floor((userPass.length-6)/2) * 10;
        if(/[A-Z]/.test(userPass))
            score+=15;
        if(/[a-z]/.test(userPass))
            score+=15;
        if(/[0-9]/.test(userPass))
            score+=20;
        if(/[!@#$%^&*]/.test(userPass))
            score+=25;
        if (score>100)
            document.getElementById("result").innerText = "Perfect";
        else if(score>91)
            document.getElementById("result").innerText = "Very Strong";
        else if(score>71)
            document.getElementById("result").innerText = "Strong";
        else if(score>51)
            document.getElementById("result").innerText = "Medium";
        else if(score>31)
            document.getElementById("result").innerText = "Weak";
        else 
            document.getElementById("result").innerText = "Very Weak";

        if(attempt>8 && score<71)
            document.getElementById("result").innerText = "Need Practice!";
    }
    document.getElementById("result").innerText += " "+ score;

}

let btnClick = document.getElementById("checkBtn");
btnClick.addEventListener("click",checkStrength);