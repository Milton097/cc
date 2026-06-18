const home_url = site_url.home_url;
console.log('home',home_url)
if(!localStorage.getItem('courseData')){
    console.log("local storage is empty");
    // Perform GET request
    fetch('https://cc.hashhackcode.com/wp-json/v1/courses/')
    // Response
    .then(response=>{
        if(!response.ok)
            {
                throw new error("response was not ok");
            }
        // Parse the response if everyting's fine
        return response.json();
    })
    // Handle the parsed data
    .then(data=>{
        localStorage.setItem("courseData",JSON.stringify(data));
    })
    .catch(error=>{
        console.error("error with fetch operation ", error);
    })
}
else{
console.log(JSON.parse(localStorage.getItem('practiceData')));
}

if(!localStorage.getItem('practiceData')){
    console.log("local storage is empty");
    // Perform GET request
    fetch('https://cc.hashhackcode.com/wp-json/v1/practice/')
    // Response
    .then(response=>{
        if(!response.ok)
            {
                throw new error("response was not ok");
            }
        // Parse the response if everyting's fine
        return response.json();
    })
    // Handle the parsed data
    .then(data=>{
        localStorage.setItem("practiceData",JSON.stringify(data));
    })
    .catch(error=>{
        console.error("error with fetch operation ", error);
    })
}
else{
console.log(JSON.parse(localStorage.getItem('practiceData')));
}

if(!localStorage.getItem('skillData')){
    console.log("local storage is empty");
    // Perform GET request
    fetch('https://cc.hashhackcode.com/wp-json/v1/skills/')
    // Response
    .then(response=>{
        if(!response.ok)
            {
                throw new error("response was not ok");
            }
        // Parse the response if everyting's fine
        return response.json();
    })
    // Handle the parsed data
    .then(data=>{
        localStorage.setItem("skillData",JSON.stringify(data));
    })
    .catch(error=>{
        console.error("error with fetch operation ", error);
    })
}
else{
console.log(JSON.parse(localStorage.getItem('skillData')));
}

if(!localStorage.getItem('projectData')){
    console.log("local storage is empty");
    // Perform GET request
    fetch('https://cc.hashhackcode.com/wp-json/v1/project/')
    // Response
    .then(response=>{
        if(!response.ok)
            {
                throw new error("response was not ok");
            }
        // Parse the response if everyting's fine
        return response.json();
    })
    // Handle the parsed data
    .then(data=>{
        localStorage.setItem("projectData",JSON.stringify(data));
    })
    .catch(error=>{
        console.error("error with fetch operation ", error);
    })
}
else{
console.log(JSON.parse(localStorage.getItem('skillData')));
}

if(!sessionStorage.getItem('studentData')){
// Sample data
var studentData = {
    "Student Name": "John Doe",
    "Student ID": "123456",
    "Modules": [
        {
            "module_id": 27,
            "module_name": "HTML & CSS",
            "module_code": "F1",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_id": "45",
                    "activity_type": "lesson",
                    "activity_name": "Lesson 1",
                    "activity_slot": "1",
                    "activity_completed": false
                },
                {
                    "activity_id": "46",
                    "activity_type": "assessment",
                    "activity_name": "Assessment 1",
                    "activity_slot": "2",
                    "activity_completed": false
                },
                {
                    "activity_id": "48",
                    "activity_type": "lesson",
                    "activity_name": "Lesson 2",
                    "activity_slot": "3",
                    "activity_completed": false
                },
                {
                    "activity_id": "47",
                    "activity_type": "assessment",
                    "activity_name": "Assessment 2",
                    "activity_slot": "4",
                    "activity_completed": false
                }
                // Add more activities as needed
            ]
        },
        {
            "module_id": 7,
            "module_name": "Creator - Web - User Interface",
            "module_code": "CW1",
            "module_completed": true,
            "total_activities": [
                {
                    "activity_id": "39",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 1",
                    "activity_slot": "1",
                    "activity_completed": false
                },

                {
                    "activity_id": "30",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 2",
                    "activity_slot": "3",
                    "activity_completed": false
                },
 
                // Add more activities as needed
            ]
        },
        {
            "module_id": 7,
            "module_name": "Creator - Art - Image Art",
            "module_code": "CA1",
            "module_completed": true,
            "total_activities": [
                {
                    "activity_id": "39",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 1",
                    "activity_slot": "1",
                    "activity_completed": false
                },

                {
                    "activity_id": "30",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 2",
                    "activity_slot": "3",
                    "activity_completed": false
                },

                // Add more activities as needed
            ]
        },
        {
            "module_id": 7,
            "module_name": "Creator - Math - Pixel Pattern",
            "module_code": "CM1",
            "module_completed": true,
            "total_activities": [
                {
                    "activity_id": "39",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 1",
                    "activity_slot": "1",
                    "activity_completed": false
                },

                {
                    "activity_id": "30",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 2",
                    "activity_slot": "3",
                    "activity_completed": false
                },

                // Add more activities as needed
            ]
        },
        {
            "module_id": 7,
            "module_name": "Artist - Elementary",
            "module_code": "A1",
            "module_completed": true,
            "total_activities": [
                {
                    "activity_id": "39",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 1",
                    "activity_slot": "1",
                    "activity_completed": false
                },

                {
                    "activity_id": "30",
                    "activity_type": "lesson",
                    "activity_name": "Test Lesson 2",
                    "activity_slot": "3",
                    "activity_completed": false
                },
        
                // Add more activities as needed
            ]
        },
        {
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        },{
            "module_id": 48,
            "module_name": "Fundamental - Web Animation",
            "module_code": "F2",
            "module_completed": false,
            "total_activities": [
                {
                    "activity_slot": 1,
                    "activity_id": 201,
                    "activity_type": "Lab",
                    "activity_name": "Motion Experiment",
                    "activity_completed": false
                },
                // Add more activities as needed
            ]
        }
        // Add more modules as needed
    ],
    "Skills":[
        {
        'skill1' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill2' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill3' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill4' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill5' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill6' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill7' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill8' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        {
        'skill9' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill10' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill11' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill12' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill13' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill14' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill15' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill16' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill17' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill18' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill19' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
         {
        'skill20' : {
            'sk1' : false,
            'sk2' : false,
            'sk3' : false,
            'sk4' : false,
            'sk5' : false
            }
        },
        
    ]
};



// Convert the object to a JSON string
var jsonData = JSON.stringify(studentData);

// Store the JSON string in session storage
sessionStorage.setItem('studentData', jsonData);


}

// Retrieve the JSON string from session storage
var retrievedData = sessionStorage.getItem('studentData');

// Parse the JSON string back to an object
var parsedData = JSON.parse(retrievedData);
console.log("jcole",parsedData.Skills[0].skill1.sk1);
// Now you can use parsedData variable to access and manipulate the stored data
console.log(parsedData);

let arr = []
fetch('https://cc.hashhackcode.com/wp-json/v1/overview')
.then(response=>{
    if(!response.ok){
        throw new error(' issue in overview fetch request');
    }

    return response.json();
})
.then(data=>{ 
    data.forEach(dt=>{
        dt.module_name = dt.module_name.replace(/&#038;/g, '&');
    })
    console.log(data)
    arr = data;
    console.log('arrr',arr)
    console.log(parsedData.Modules)
    let col1 = document.getElementById('col1');
    let col2 = document.getElementById('col2');
    let col3 = document.getElementById('col3');

for(let i =0; i<arr.length;i++){
    if(i<5)
        colConstruct(arr, i ,col1)
    else if(i<10)
        colConstruct(arr, i , col2)
    else if(i<15)
        colConstruct(arr, i , col3)

}
})
.catch(error=>{
    console.error("error with fetch operation ", error);
});

function colConstruct(arr, i ,col){
    let svg1Container = document.getElementById("svg1Container");
    let svg2Container = document.getElementById("svg2Container");
    let anchor = document.createElement('a');
    anchor.setAttribute('href', home_url + `'/course/?id=${arr[i].module_code}`);

    let div = document.createElement('div');
    if(i===0||i===5||i===10)
        div.classList.add('border');
    div.classList.add('inner');

    let span = document.createElement('span');
    let img = document.createElement('img');
    console.log(parsedData)
    console.log(arr)
    const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg.setAttribute("width", "270");
    svg.setAttribute("height", "50");

    const line = document.createElementNS("http://www.w3.org/2000/svg", "line");
    line.setAttribute("x1", "130");
    line.setAttribute("y1", "50");
    line.setAttribute("x2", "130");
    line.setAttribute("y2", "0");
    line.setAttribute("stroke-width", "3");

    const svg2 = document.createElementNS("http://www.w3.org/2000/svg","svg");
    svg2.setAttribute("width", "60");
    svg2.setAttribute("height", "420");
    const polyline1 = document.createElementNS('http://www.w3.org/2000/svg', "polyline");
    polyline1.setAttribute("points", "30,410 0,410 30,410 30,50 60,50 30,50");
    polyline1.setAttribute("stroke-width", "4");

    const svg3 = document.createElementNS("http://www.w3.org/2000/svg","svg");
    svg3.setAttribute("width", "60");
    svg3.setAttribute("height", "420");
    const polyline2 = document.createElementNS('http://www.w3.org/2000/svg', "polyline");
    polyline2.setAttribute("points", "30,410 0,410 30,410 30,50 60,50 30,50");
    polyline2.setAttribute("stroke", "white");
    polyline2.setAttribute("stroke-width", "4");

    let button = document.createElement('button');

    if(parsedData.Modules[i].module_completed === true){
        img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/tick.png');
        
        if(i===4)
            {
            polyline1.setAttribute("stroke","red");
            console.log("?hello",i);
            }
        else if(i===9){
            polyline2.setAttribute("stroke","red");
            console.log("whut",i)
        }
        else
            line.setAttribute("stroke", "red");
        button.style.cursor = "pointer";
    }
    else if(i===0|| i===5||i===10){
        if(parsedData.Modules[i].module_completed === false  ){
            console.log("HUIHHH", parsedData.Modules[i-1])
            
            line.setAttribute("stroke", "white");
            polyline1.setAttribute("stroke", "white");
            polyline2.setAttribute("stroke", "white");
            if(parsedData.Modules[i-1]== undefined){
                button.style.cursor = "pointer";
                img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/play.png');
                anchor.removeEventListener('click', handleClick)
            }
            else if(parsedData.Modules[i-1].module_completed===true){
                button.style.cursor = "pointer";
                img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/play.png');
                anchor.removeEventListener('click', handleClick)
            }
            else{
                img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/lock.png');
                button.style.cursor = "not-allowed";
                anchor.addEventListener('click', handleClick)
            }
            
        }

    }

    else if(parsedData.Modules[i].module_completed === false && parsedData.Modules[i-1].module_completed === true){
        img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/play.png');
        line.setAttribute("stroke", "white");
        polyline1.setAttribute("stroke", "white");
        polyline2.setAttribute("stroke", "white");
        anchor.removeEventListener('click', handleClick)
        button.style.cursor = "pointer";
    }

    else{
        img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/lock.png');
        line.setAttribute("stroke", "white");
        button.style.cursor = "not-allowed";

        anchor.addEventListener('click', handleClick)
    }

    console.log(i)
    button.textContent = arr[i].module_name;
    if(i===0||i===5||i===10){
        button.classList.add('btn_top', 'green');
        img.classList.add('green')
    }
    if(i===1||i===6||i===11){
        button.classList.add('btn_top', 'pink');
        img.classList.add('pink')
    }
    if(i===2||i===7||i===12){
        button.classList.add('btn_top', 'orangered');
        img.classList.add('orangered')
    }
    if(i===3||i===8||i===13){
        button.classList.add('btn_top', 'yellow');
        img.classList.add('yellow')
    }
    if(i===4||i===9||i===14){
        button.classList.add('btn_top', 'skyblue');
        img.classList.add('skyblue')
    }
    div.appendChild(img);
    div.appendChild(span);
    div.appendChild(button);

// Append the div to the anchor element
    anchor.appendChild(div);
    col.appendChild(anchor);


    if(i !== 4 && i !== 9 && i !== 14){
    svg.appendChild(line)
    col.appendChild(svg)
    }
    else if(i === 4 ){
        svg2.appendChild(polyline1)
        svg1Container.appendChild(svg2)
    }

    else if(i === 9 ){
        svg3.appendChild(polyline2)
        svg2Container.appendChild(svg3)
    }
    
}

const handleClick = (e) => {
    e.preventDefault();
    // Add your custom logic here
};