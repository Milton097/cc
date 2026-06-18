// let studentDataPractice = JSON.parse(sessionStorage.getItem('studentData'));
// let cd = JSON.parse(localStorage.getItem('courseData'));
// let projectData = JSON.parse(localStorage.getItem('projectData'));

// let completedModules = []
// let currentModule = []
// let modCode = 'F1'


// console.log(studentDataPractice.Modules[0].module_code === modCode)
// let projectActivityFilter  = []
// console.log(projectData)
// for(let i = 0 ; i< projectData.length ; i++){
    
//     projectActivityFilter.push(cd.filter(it=>it.activity_id=== projectData[i].activity_id) )

// }
// projectActivityFilter = projectActivityFilter.filter(array=>array.length>0);
// console.log('woah',projectActivityFilter);
// console.log('siuu',completedModules);

// function pleaseWork(modCode){
//     console.log(modCode)
//     currentModule = studentDataPractice.Modules.filter(it=>it.module_code === modCode);
//     console.log("nooo", currentModule);
//     const projectContainer = document.getElementById('projectContainer');
//     let filteredActivities = currentModule.total_activities.filter(it=> it.activity_id ===)
//     for( let i = 0 ; i < projectData.length ; i++){
//         let outerDiv = document.createElement('div');
//         outerDiv.className = `inner ${projectData[i].project_level}`;
//         let h3 = document.createElement('h3');
//         h3.textContent = projectData[i].project_level;
//     }
// }

// pleaseWork(modCode);

sessionStorage.setItem("courseUrl", window.location.href);
const id = 'F1';

var retrievedData = localStorage.getItem('projectData');
var parsedData = JSON.parse(retrievedData);
var container = document.getElementById("navContainer");

let coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));
let studentDataPractice = JSON.parse(sessionStorage.getItem('studentData'));

for ( let i = 0 ; i < studentDataPractice.Modules.length; i++){
    console.log(studentDataPractice.Modules[i]);
    if(i===0){
        var button = document.createElement("button");
        // Set the class for the button
        if(i===0)
            button.className = "btn1";
        else
            button.className = "btn2";

        // Create a new anchor element
        var anchor = document.createElement("a");
        
        anchor.textContent = studentDataPractice.Modules[i].module_name;

        button.appendChild(anchor);

        // Append the button element to the container
        container.appendChild(button);

        button.addEventListener("click", function () {
            // Set the class of the clicked button to btn1
            this.className = "btn1";
            // Iterate over all buttons and set their class to btn2 except the clicked one
            var buttons = document.querySelectorAll("#navContainer button");
            buttons.forEach(function (btn) {
                if (btn !== this) {
                    btn.className = "btn2";

                }
            }, this);

            let btnVal =  this.textContent.trim()
            console.log(btnVal)
            let code = studentDataPractice.Modules.filter(it=>it.module_name === btnVal)
            console.log('code',code[0].module_code);
            performFilter(code[0].module_code);
        });
    }

    else if(i> 0 && studentDataPractice.Modules[i-1].module_completed === true){
        var button = document.createElement("button");
        // Set the class for the button
        if(i===0)
            button.className = "btn1";
        else
            button.className = "btn2";

        // Create a new anchor element
        var anchor = document.createElement("a");
        
        anchor.textContent = studentDataPractice.Modules[i].module_name;

        button.appendChild(anchor);

        // Append the button element to the container
        container.appendChild(button);

        button.addEventListener("click", function () {
            // Set the class of the clicked button to btn1
            this.className = "btn1";
            // Iterate over all buttons and set their class to btn2 except the clicked one
            var buttons = document.querySelectorAll("#navContainer button");
            buttons.forEach(function (btn) {
                if (btn !== this) {
                    btn.className = "btn2";

                }
            }, this);

            let btnVal =  this.textContent.trim()
            console.log(btnVal)
            let code = studentDataPractice.Modules.filter(it=>it.module_name === btnVal)
            console.log('code',code[0].module_code);
            performFilter(code[0].module_code);
        });
    }
}

function performFilter(id){
let filteredStudentData = studentDataPractice.Modules.filter(st=>st.module_code === id);
console.log('filtered data based on modcode',filteredStudentData)
console.log('Project Data', parsedData )

projectContainer.innerHTML = '';



// let finalParsedArray = finalArray.flatMap(data =>{
//    return parsedData.filter(it=>it.activity_id === data.activity_id)
// })

let filteredParsedData = parsedData.filter(it=>it.module_code === id);
    let finalArray = filteredParsedData.flatMap(data => {
        return filteredStudentData[0].total_activities.filter(activity => activity.activity_id === data.activity_id);
    });
    console.log('project which belongs to the current mod code',finalArray);
    console.log(' finall project table which we got through fetch and filtered using id',filteredParsedData)

    for(let i = 0 ; i < filteredParsedData.length ; i++){

        const projectContainer = document.getElementById('projectContainer');

        let act_id = filteredParsedData[i].project_id;
        const anchor = document.createElement('a');
        anchor.href = `/project/${act_id}`;
        const outerDiv = document.createElement('div');
        let status =''
        if(finalArray[i].activity_completed == true)  
            status = `${filteredParsedData[i].project_level}`
        else
            status = 'locked'
        console.log(filteredParsedData[i].level)
        outerDiv.className = `inner ${filteredParsedData[i].project_level} ${status}`;

        const h3 = document.createElement('h3');
        h3.textContent = filteredParsedData[i].project_level;
        outerDiv.appendChild(h3);

        const h1 = document.createElement('h1');
        h1.textContent = `project ${i+1}`;
        outerDiv.appendChild(h1);

        // const h2 = document.createElement('h2');
        // h2.textContent = filteredStudentData;
        // outerDiv.appendChild(h2);
        anchor.appendChild(outerDiv)
        projectContainer.appendChild(anchor);
    }
}

performFilter(id)