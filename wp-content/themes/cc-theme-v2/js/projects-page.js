const id = 'F1';
var retrievedData = localStorage.getItem('projectData');
var parsedData = JSON.parse(retrievedData);
var container = document.getElementById("navContainer");

let coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));
let studentDataPractice = JSON.parse(sessionStorage.getItem('studentData'));
studentDataPractice = studentDataPractice;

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
            // sessionStorage.setItem("projectID", code[0].module_code);
            console.log('update 1 storage');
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
            console.log('update 2 storage');
            // sessionStorage.setItem("projectID", code[0].module_code);
            performFilter(code[0].module_code);
        });
    }
}

function performFilter(id) {
    let pass = id;
    let filteredStudentData = studentDataPractice.Modules.filter(st => st.module_code === id);
    console.log('filtered data based on modcode', filteredStudentData);
    console.log('Project Data', parsedData);

    projectContainer.innerHTML = '';

    let filteredParsedData = parsedData.filter(it => it.module_code === id);
    console.log("filter parsed data", filteredParsedData);

    let finalArray = filteredParsedData.flatMap(data => {
        return filteredStudentData[0].total_activities.filter(activity => activity.activity_id === data.activity_id);
    });
    console.log('project which belongs to the current mod code', finalArray);
    console.log('final project table which we got through fetch and filtered using id', filteredParsedData);

    for (let i = 0; i < filteredParsedData.length; i++) {
        const projectContainer = document.getElementById('projectContainer');

        let act_id = filteredParsedData[i].project_id;
        const anchor = document.createElement('a');
        anchor.addEventListener('dragstart', (e) => e.preventDefault());
        anchor.setAttribute('draggable','false');
        anchor.href = `/project/${act_id}`;
        const outerDiv = document.createElement('div');
        let status = '';
        if (finalArray[i].activity_completed == true)
            status = `${filteredParsedData[i].project_level}`;
        else
            status = 'locked';
        console.log(filteredParsedData[i].project_level);
        outerDiv.className = `inner ${filteredParsedData[i].project_level} ${status}`;
        outerDiv.style.display = 'block'; // Ensure project cards are visible initially

        // Set the background image URL
        // let filename = filteredParsedData[i].image_filename; // e.g. "Proj-F1-1.png"
        // let nameWithoutExt = filename.replace(/\.[^/.]+$/, "");
        // outerDiv.style.backgroundImage = `url('https://cc.hashhackcode.com/${nameWithoutExt}')`;
        let imageUrl = filteredParsedData[i].image_filename; // Full URL from database
        outerDiv.style.backgroundImage = `url('${imageUrl}')`;
        outerDiv.style.backgroundSize = 'contain';
        outerDiv.style.backgroundPosition = 'center';

        const h3 = document.createElement('h3');
        h3.textContent = filteredParsedData[i].project_level;
        outerDiv.appendChild(h3);

        const h1 = document.createElement('h1');
        h1.textContent = `project ${i+1}`;
        outerDiv.appendChild(h1);

        const h2 = document.createElement('h2');
        console.log('filteredStudentData[0]', filteredStudentData[0]);
        h2.textContent = `${filteredStudentData[0].module_name}`;
        outerDiv.appendChild(h2);

        anchor.appendChild(outerDiv);
        projectContainer.appendChild(anchor);
    }

    // Add event listeners to difficulty buttons
    document.querySelectorAll('#categorySelect button').forEach(button => {
        button.addEventListener('click', function () {
            if (this.value != "All")
                filterCoursesByDifficulty(this.value, filteredParsedData, finalArray, filteredStudentData);
            else
                performFilter(pass);
        });
    });
}

performFilter(id)

// Function to filter and render courses based on difficulty level
function filterCoursesByDifficulty(difficulty, filteredParsedData, finalArray, filteredStudentData) {
    console.log('difficulty', difficulty);

    // Get all project cards
    const projectCards = document.querySelectorAll('#projectContainer .inner');

    // Loop through each project card
    projectCards.forEach((card, index) => {
        const projectLevel = filteredParsedData[index].project_level;
        const anchor = card.closest('a'); // Get the closest anchor element

        // If the project level matches the selected difficulty, show the card and its parent anchor
        if (projectLevel === difficulty) {
            anchor.style.display = 'block';
        } else {
            // Otherwise, hide the card and its parent anchor
            anchor.style.display = 'none';
        }
    });
}
