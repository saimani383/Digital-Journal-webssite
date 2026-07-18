loadEntries();

// Load theme
if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark");
    document.getElementById("themeBtn").innerHTML="☀️ Light Mode";
}

// Theme Toggle
document.getElementById("themeBtn").onclick=function(){

    document.body.classList.toggle("dark");

    if(document.body.classList.contains("dark")){
        localStorage.setItem("theme","dark");
        this.innerHTML="☀️ Light Mode";
    }
    else{
        localStorage.setItem("theme","light");
        this.innerHTML="🌙 Dark Mode";
    }

};

// Load Entries
function loadEntries(){

    fetch("fetch.php")
    .then(res=>res.text())
    .then(data=>{

        document.getElementById("journalList").innerHTML=data;

        updateStats();

    });

}

// Save or Update Entry
document.getElementById("journalForm").onsubmit=function(e){

    e.preventDefault();

    let formData=new FormData();

    formData.append("id",document.getElementById("id").value);
    formData.append("title",document.getElementById("title").value);
    formData.append("entry_date",document.getElementById("entry_date").value);
    formData.append("mood",document.getElementById("mood").value);
    formData.append("content",document.getElementById("content").value);

    let file="add.php";

    if(document.getElementById("id").value!="")
        file="update.php";

    fetch(file,{
    method:"POST",
    body:formData
})
.then(response => response.text())
.then(data=>{

    alert("✅ Journal saved successfully!");

    document.getElementById("journalForm").reset();
    document.getElementById("id").value="";

    loadEntries();

})
.catch(()=>{

    alert("❌ Something went wrong.");

});

};

// Delete Entry
function deleteEntry(id){

    if(confirm("Are you sure you want to delete this journal?")){

        fetch("delete.php?id="+id)
        .then(()=>{

            alert("🗑️ Journal deleted successfully!");

            loadEntries();

        });

    }

}

// Edit Entry
function editEntry(id,title,date,mood,content){

    document.getElementById("id").value=id;
    document.getElementById("title").value=title;
    document.getElementById("entry_date").value=date;
    document.getElementById("mood").value=mood;
    document.getElementById("content").value=content;

    window.scrollTo({
        top:0,
        behavior:"smooth"
    });

}

// Search
document.getElementById("search").addEventListener("keyup",function(){

    let value=this.value.toLowerCase();

    let entries=document.getElementsByClassName("entry");

    for(let i=0;i<entries.length;i++){

        let title=entries[i].getElementsByTagName("h3")[0].innerText.toLowerCase();

        if(title.indexOf(value)>-1)
            entries[i].style.display="block";
        else
            entries[i].style.display="none";

    }

});

// Statistics
function updateStats(){

    let entries=document.getElementsByClassName("entry");

    document.getElementById("totalEntries").innerHTML=entries.length;

    let today=new Date().toISOString().split("T")[0];

    let count=0;

    for(let i=0;i<entries.length;i++){

        let date=entries[i].getAttribute("data-date");

        if(date===today)
            count++;

    }

    document.getElementById("todayEntries").innerHTML=count;

}