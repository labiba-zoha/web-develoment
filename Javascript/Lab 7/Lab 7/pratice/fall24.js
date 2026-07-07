let attmpt = 0;
let random = 67; // Note: Remember to change this to the 500-5000 range for your assignment later!
let maxatt = 5;

function gusse() {
    attmpt++;
   
    let usepass = document.getElementById("password").value;
    let usernumber = Number(usepass);
    let resultElement = document.getElementById("result");
    let inputElement = document.getElementById("password");

    // 1. Check if the guess is correct first
    if (usernumber === random) {
        resultElement.innerHTML = "<br> Correct! Attempts left: " + (maxatt - attmpt);
        inputElement.disabled = true; 
        return;
    }

    // 2. If it's wrong, check if they still have attempts remaining
    if (attmpt < maxatt) {
        if (usernumber > random) {
            resultElement.innerHTML = "<br> Too high. Attempts left: " + (maxatt - attmpt);
        } else {
            resultElement.innerHTML = "<br> Too low. Attempts left: " + (maxatt - attmpt);
        }
    } 
    // 3. If they used up all 5 attempts and didn't guess it
    else {
        resultElement.innerHTML = "<br> Out of guess";
        inputElement.disabled = true;
    }
}

let btn = document.getElementById("submit");
btn.addEventListener("click", gusse);
