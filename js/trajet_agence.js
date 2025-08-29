var div_menu=document.getElementById("div_menu");
var croix=document.getElementById("croix");
var add_trajet=document.getElementById("add_trajet");//declaration du boutton d'ajout
var formulaireAjout=document.getElementById("form_ajout");// declaration du conteneur du formulaire d'ajout
var quitterFormulaire=document.getElementById("Quitter");
var ajouterTrajet=document.getElementById("Ajouter");
var btnAjoutCacher=document.getElementById("Ajouter2");
var supp_trajet=document.getElementById("supp_trajet");

function montrerMenu(){
    if (div_menu.style.display==="none")
    {
        div_menu.style.display="inline-block";
    }
    else
    {
        div_menu.style.display="none"
    }}
    // code pour fermer la barre des options
    croix.addEventListener("click",function(){
        div_menu.style.display="none"
    },false)
    //code pour afficher le formulaire d'ajout d'un trajet
    add_trajet.addEventListener("click",function () {
            div_menu.style.display="none";
            formulaireAjout.style.display="inline-block";
            
    },false);
    quitterFormulaire.addEventListener("click",function (){
        formulaireAjout.style.display="none";
    },false);
    // code pour simuler le click du boutton caché d'ajout de trajet
    ajouterTrajet.addEventListener("click",function(){
        btnAjoutCacher.click();
    },false);
