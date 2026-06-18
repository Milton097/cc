sessionStorage.setItem("courseUrl", window.location.href);
const urlParams = new URLSearchParams(window.location.search);
console.log(urlParams)
const id = urlParams.get('sk');
console.log(id);
console.log(data.themeData);
let sk;
const modElement = document.getElementById('mod');

if (modElement) {
    switch (id) {
        case 'syntax':
            modElement.innerHTML = 'Syntax';
            sk = 'skill1';
            break;
        case 'tags':
            modElement.innerHTML = 'Tags';
            sk = 'skill2';
            break;
        case 'nesting':
            modElement.innerHTML = 'Nesting';
            sk = 'skill3';
            break;
        case 'selectors':
            modElement.innerHTML = 'Selectors';
            sk = 'skill4';
            break;
        case 'borderandshadow':
            modElement.innerHTML = "Border And Shadows";
            sk = 'skill5';
            break;
        case 'background':
            modElement.innerHTML = "Background";
            sk = 'skill6';
            break;

        case 'layoutandspacing':
            modElement.innerHTML = 'Layout And Spacing';
            sk = 'skill7';
            break;
        case 'transform':
            modElement.innerHTML = 'Transform';
            sk = 'skill8';
            break;
        case 'fontandtext':
            modElement.innerHTML = 'Font And Text';
            sk = 'skill9';
            break;
        case 'imagefilter':
            modElement.innerHTML = 'Image Filter';
            sk = 'skill10';
            break;
        case 'animation':
            modElement.innerHTML = 'Animation';
            sk = 'skill11';
            break;
        case 'conceptualmath':
            modElement.innerHTML = 'Conceptual Math';
            sk = 'skill12';
            break;
        case 'algebra':
            modElement.innerHTML = 'Algebra';
            sk = 'skill13';
            break;
        case 'geometry':
            modElement.innerHTML = 'Geometry';
            sk = 'skill14';
            break;
        case 'patternrecognition':
            modElement.innerHTML = 'Pattern Recognition';
            sk = 'skill15';
            break;
        case 'algorithmicthinking':
            modElement.innerHTML = 'Algorithmic Thinking';
            sk = 'skill16';
            break;
        case 'logicalreasoning':
            modElement.innerHTML = 'Logical Reasoning';
            sk = 'skill17';
            break;
        case 'visualcomposition':
            modElement.innerHTML = 'Visual Composition';
            sk = 'skill18';
            break;
        case 'colortheory':
            modElement.innerHTML = 'Color Theory';
            sk = 'skill29';
            break;
        case 'visualstorytelling':
            modElement.innerHTML = 'Visual Story Telling';
            sk = 'skill20';
            break;
        default:
            modElement.innerHTML = '';
    }
}


let coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));
var retrievedData = sessionStorage.getItem('studentData');
var parsedData = JSON.parse(retrievedData);
console.log(parsedData);

let skillLocalStorage =JSON.parse(localStorage.getItem('skillData'));
skillLocalStorage = skillLocalStorage.filter(it=>it.skill_code == sk)
console.log(skillLocalStorage);

let filterSkills = parsedData.Modules.flatMap(module =>
    module.total_activities.filter(activity =>
        skillLocalStorage.some(skill => skill.activity_id === activity.activity_id)
    )
);

console.log(filterSkills);
for(let i = 0 ; i < skillLocalStorage.length; i++){
    
    let skillsPageContainer = document.getElementById('skillsPageContainer');
    let div = document.createElement('div');
    div.className = 'inner';

    let img = document.createElement('img');
    if(i==0)
        img.src = data.themeData + `/img/skill-cards/${id}/Orange.png`   
    else if (i==1)
        img.src = data.themeData + `/img/skill-cards/${id}/Yellow.png` 
    else if (i==2)
        img.src = data.themeData + `/img/skill-cards/${id}/Green.png` 
    else if (i==3)
        img.src = data.themeData + `/img/skill-cards/${id}/Blue.png` 
    else
        img.src = data.themeData + `/img/skill-cards/${id}/Purple.png` 

    // Create the "Completed" button
    let completedButton = document.createElement('button');
    completedButton.textContent = 'Completed';

    for(let j = 0; j < filterSkills.length; j++){
        if(skillLocalStorage[i].activity_id === filterSkills[j].activity_id && filterSkills[j].activity_completed === true){
            img.style.filter = 'grayscale(0%)';
        }
        else if(skillLocalStorage[i].activity_id === filterSkills[j].activity_id && filterSkills[j].activity_completed === false){
            img.style.filter = 'grayscale(100%)';
        }
        }

    // Append all elements to the div
    div.appendChild(img);
    div.appendChild(completedButton);

    skillsPageContainer.appendChild(div);
}