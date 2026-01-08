//get request in ajax
let getData=document.getElementById("getData");
//console.log(getData);
getData.addEventListener('click',()=>{
 // alert (1); 
 //object CREATION
 let xhr=new XMLHttpRequest();
 xhr.open('GET','ajaxdata.txt',true); //what happend if I write false? ); // true means asychronious and false means sychronious second post is dependent on the first one 
//console.log("i am get request");
xhr.onprogress=function(){
    console.log("i am progress request");

}
xhr.onreadystatechange=function(){
    console.log("Resady state is"+xhr.readyState);
}

xhr.onload=function(){
    if(this.status===200){

        console.log(this.responseText);
    }else{
        console.log("page not found");
    

    }
   

}
xhr.send();
//for false
//console.log("I am last line");




})
