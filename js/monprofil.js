function editRow(element){
    let row=element.parentNode.parentNode;  //obtient la ligne (tr) du bouton clique
   for(let i=0;i<row.cells.length-1;i++){
    let cell=row.cells[i]; //obtient chaque cellule de la ligne
    let currentValue=cell.innerText //recupere la valeur actuelle
    cell.innerHTML=`<input type="text" value="${currentValue}"/>`; //remplace par un champ de saisie
     
    //change l'icone pour permettre la sauvegarde
    element.innerHTML="&#128190;"
    element.setAttribute('onclick','saveRow(this)'); //change la fonction appelee
   }

   function saveRow(element){
    let row=element.parentNode.parentNode;

    for(let i=0; i<row.cells.length-1;i++){
        let cell=row.cells[i];
        let newValue=cell.querySelector('input').value; // recupere la nouvelle valeur
        cell.innerHTML=newValue; //met a jour la cellule avec la nouvelle valeur

        //change l'icone pour revenir a l'edition
        element.innerHTML='&#9998;' ;
        element.setAttribute('onclick','editRow(this)'); //retablit la fonction originale
    }
   }
    alert("Modifier les informations de :" + row.cells[1].innerText );
}
function deleteRow(element){
    let row=element.parentNode.parentNode;
    row.remove();
   
}
function viewRow(element){
    let row=element.parentNode.parentNode;
    alert("Afficher les details pour :" + row.cells[1].innerText );
} 


document.getElementById('date').innerText=new Date().toLocaleDateString();
//fonction pour imprimer le document
document.getElementById('Maliste').addEventListener('click',function(){
    window.print();
});
document.getElementById('liste').addEventListener('click', function(){
    var menu=document.getElementById('listePresence');
    if (menu.style.display==='block'){
        menu.style.display='none';
    } else{
        menu.style.display='block';
    }
});

function updateTimeAndDate(){
    const now=new Date();

    //obtenir l'heure
    const hours=now.getHours().toString().padStart(2,'0');
    const minutes=now.getMinutes().toString().padStart(2,'0');
    const seconds=now.getSeconds().toString().padStart(2,'0');

    document.getElementById('time').textContent=`Heure: ${hours}:${minutes}:${seconds}`;

    //obtenir la date
    const day=now.getDate().toString().padStart(2,'0');
    const month=(now.getMonth()+ 1).toString().padStart(2,'0'); //les mois commencecent a 0
    const year=now.getFullYear();

    document.getElementById('date').textContent=`Date: ${day}/${month}/${year}`;

}
setInterval(updateTimeAndDate,1000);
//initialiser des le chargement 
updateTimeAndDate();

const logoutBtn=document.getElementById("Deconnexion");
logoutBtn.addEventListener("click", ()=>{
    logoutBtn.textContent="Deconnexion en cours...";
    logoutBtn.disabled=true;

    setTimeout(()=>{
    const confirmation=confirm("Voulez-vous vraiment vous deconnecter?");
    if(confirmation){
        alert("Vous avez ete deconnecte avec succes!");
        window.location.href="connexion.html";
    }
    else{
        alert("Deconnexion echouee!");
        logoutBtn.disabled=false;
        logoutBtn.textContent="Deconnexion";
    }
}, 2000);
})