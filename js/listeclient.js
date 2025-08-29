function modifiertableau(element){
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

document.getElementById('liste').addEventListener('click', function(){
    var menu=document.getElementById('listePresence');
    if (menu.style.display==='block'){
        menu.style.display='none';
    } else{
        menu.style.display='block';
    }
});