//go to fake store api

let getData=document.getElementById("getData");
//console.log(getData);
getData.addEventListener('click',()=>{
 // alert (1); 
 //object CREATION
 let xhr=new XMLHttpRequest();
 xhr.open('POST','https://fakestoreapi.com/products',true); //what happend if I write false? ); // true means asychronious and false means sychronious second post is dependent on the first one 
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
data={title:"ajax"};
xhr.send(data);
//for false
//console.log("I am last line");




})
