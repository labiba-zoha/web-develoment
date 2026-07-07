let total = 0;
let attempt = 0;
const goal = 2000;

function checkcalgo() {

    let calories = Number(document.getElementById("pass").value);

    total += calories;
    attempt++;

    let message = "";

    if (total >= 0 && total <= 800) {
        message = "You're off to a healthy start!";
    }
    else if (total >= 801 && total <= 1600) {
        message = "Good progress, keep it balanced!";
    }
    else if (total >= 1601 && total <= 1999) {
        message = "Almost at your limit!";
    }
    else {
        message = "Goal reached! Stay mindful!";
    }

    if (attempt > 10 && total < goal) {
        message = "Be cautious of frequent snacking!";
    }

    document.getElementById("result").innerHTML =
        "<b>Total Calories:</b> " + total +
        "<br><b>Entries:</b> " + attempt +
        "<br><b>Feedback:</b> " + message;

    
}

let btn = document.getElementById("checkbtn");
btn.addEventListener("click", checkcalgo);