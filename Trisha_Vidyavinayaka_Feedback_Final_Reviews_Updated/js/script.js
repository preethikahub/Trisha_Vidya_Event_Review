document.addEventListener("DOMContentLoaded",function(){
 const menuBtn=document.getElementById("menuBtn"),navMenu=document.getElementById("navMenu");
 if(menuBtn&&navMenu){menuBtn.addEventListener("click",()=>navMenu.classList.toggle("active"));document.querySelectorAll("#navMenu a").forEach(a=>a.addEventListener("click",()=>navMenu.classList.remove("active")));}
 const radios=document.querySelectorAll('input[name="user_type"]'),student=document.getElementById("studentFields"),staff=document.getElementById("staffFields"),nts=document.getElementById("nonStaffFields"),course=document.getElementById("course"),section=document.getElementById("section");
 function update(type){if(!student)return;student.classList.remove("active");staff&&staff.classList.remove("active");nts&&nts.classList.remove("active");if(course)course.required=false;if(section)section.required=false;if(type==="Student"){student.classList.add("active");if(course)course.required=true;if(section)section.required=true}else if(type==="Staff"){staff&&staff.classList.add("active")}else if(type==="Non-Teaching Staff"){nts&&nts.classList.add("active")}}
 radios.forEach(r=>r.addEventListener("change",function(){update(this.value)}));
 const form=document.getElementById("feedbackForm");
 if(form){form.addEventListener("submit",function(e){const selected=document.querySelector('input[name="user_type"]:checked');if(!selected){e.preventDefault();alert("Please select Student, Teaching Staff or Non-Teaching Staff.");return}if(selected.value==="Student"&&(!course.value||!section.value)){e.preventDefault();alert("Please select Course / Class and Section.");return}});}
 const lightbox=document.getElementById("lightbox"),lbImg=document.getElementById("lightboxImg"),lbClose=document.getElementById("lightboxClose");
 document.querySelectorAll(".gallery-item").forEach(item=>item.addEventListener("click",()=>{if(lightbox){lbImg.src=item.dataset.full;lightbox.classList.add("show")}}));
 if(lbClose)lbClose.addEventListener("click",()=>lightbox.classList.remove("show"));
 if(lightbox)lightbox.addEventListener("click",e=>{if(e.target===lightbox)lightbox.classList.remove("show")});
 document.addEventListener("keydown",e=>{if(e.key==="Escape"&&lightbox)lightbox.classList.remove("show")});
});