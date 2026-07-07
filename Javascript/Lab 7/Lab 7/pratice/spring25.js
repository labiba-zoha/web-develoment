let attp=0;
function checkstr()
{
    attp++;
    let score=0;
    let userpass=document.getElementById("password").value;
    // console.log(userpass);
    if(userpass.length<6)
    {
        document.getElementById("result").innerHTML
        ="<b> minium 6 chreacter required<br>";
    }
    else
    {
        score+=Math.floor((userpass.length-6)/2)*10;
        if(/[A-Z]/.test(userpass))
            score+=15;
        if(/[a-z]/.test(userpass))
            score+=15;
        if(/[0-9]/.test(userpass))
            score+=20;
        if(/[!@#$%^&*]/.test(userpass))
            score+=25;

        if(score>100)
            document.getElementById("result").innerHTML
        ="<b> perfect password <br>";
        else if(score>91)
            document.getElementById("result").innerHTML
        ="<b> very strong <br>";
        else if(score>71)
            document.getElementById("result").innerHTML
        ="<b>strong <br>";
        else if(score>51)
            document.getElementById("result").innerHTML
        ="<b> medium <br>";
        else if(score>31)
            document.getElementById("result").innerHTML
        ="<b> weak <br>";
        else
            document.getElementById("result").innerHTML
        ="<b> very weak <br>";
        
        console.log(score);
        if(attp>8 && score<71)
            document.getElementById("result").innerHTML
        ="<b> need pratice ";



    }

}








let btn=document.getElementById("checkbtn");
btn.addEventListener("click",checkstr);