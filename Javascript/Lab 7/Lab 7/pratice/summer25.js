
let attp=0;
let total=0;
let goal=2000;
 
function calogirs(){
    attp++;
    let userpass=document.getElementById("pass").value;
 let consume=Number(userpass);
    total+=consume;
    document.getElementById("result").innerHTML
    ="<br> total calgories consumer so far"+total+"<br>";

    if(total>=0 && total<=800)
        document.getElementById("feedback").innerHTML
    ="<br> you are off to good start";
    else if(total>=801 && total<=1600)
    document.getElementById("feedback").innerHTML
    ="<br> good prcoess keep it balnce";
    else if(total>=1601 &&total<=1999)
    document.getElementById("feedback").innerHTML
    ="<br> almost at your limit";
    
    else
        document.getElementById("feedback").innerHTML
    ="<br> total calgories consumer so far"+total+"<br>";

    if(attp>10 && total<goal)
        document.getElementById("feedback").innerHTML
    =" be cautious<br>";

        

   


}

let btn=document.getElementById("checkbtn");
btn.addEventListener("click",calogirs);