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