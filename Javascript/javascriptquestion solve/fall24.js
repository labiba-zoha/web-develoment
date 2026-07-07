let attempts=0;
let rand= Math.floor(Math.random() * (5000 - 500 + 1)) + 500;
console.log(rand);
let max=5;

function gussinggame()
{
    let userguess=Number(document.getElementById("password").value);
    attempts++;
    if(userguess>rand)
        document.getElementById("result").innerHTML=
    "Too high! Attempts left: " + (max - attempts);
    else if(userguess<rand)
        document.getElementById("result").innerText =
            "Too low! Attempts left: " + (max - attempts);

            else{
             document.getElementById("result").innerText =
            "Correct! You guessed the number in " + attempts + " attempts.";
            document.getElementById("password").disabled=true;
            return;
            }

            if(attempts>max){
                document.getElementById("result").innerText =
            "Out of guesses! The secret number was " + rand;

        document.getElementById("password").disabled = true;

            }





}



let btn = document.getElementById("checkbtn");
btn.addEventListener("click", gussinggame);