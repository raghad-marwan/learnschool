   <aside class="sidebar-wrapper" data-simplebar="true">
       <div class="sidebar-header">
           <div>
               <img src="{{ asset('dashboard/assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
           </div>
           <div>
               <h4 class="logo-text">LEARNSCHOOL</h4>
           </div>
           <div class="toggle-icon ms-auto"> <i class="bi bi-list"></i>
           </div>
       </div>
       <!--navigation-->
       <ul class="metismenu" id="menu">
           @if (!auth()->user()->teacher)
               <li class="menu-label">أدوات المسؤول </li>
               <li>
                   <a href="javascript:;" class="has-arrow">
                       <div class="parent-icon"><i class="bi bi-droplet-fill"></i>
                       </div>
                       <div class="menu-title">المستويات</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.grade.index') }}"><i class="bi bi-circle"></i>جميع المستويات </a>
                       </li>

                   </ul>
               </li>
               <li>
                   <a href="javascript:;" class="has-arrow">
                       <div class="parent-icon"><i class="bi bi-basket2-fill"></i>
                       </div>
                       <div class="menu-title">الشعب</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.section.index') }}"><i class="bi bi-circle"></i>جميع الشعب </a>
                       </li>

                   </ul>
               </li>
               <li>
                   <a class="has-arrow" href="javascript:;">
                       <div class="parent-icon"><i class="bi bi-award-fill"></i>
                       </div>
                       <div class="menu-title">المعلمين</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.teacher.index') }}"><i class="bi bi-circle"></i>جميع المعلمين</a>
                       </li>

                   </ul>
               </li>



               <li>
                   <a class="has-arrow" href="javascript:;">
                       <div class="parent-icon"><i class="bi bi-award-fill"></i>
                       </div>
                       <div class="menu-title">الطلاب</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.student.index') }}"><i class="bi bi-circle"></i>جميع الطلاب</a>
                       </li>

                   </ul>
               </li>
               <li>
                   <a class="has-arrow" href="javascript:;">
                       <div class="parent-icon"><i class="bi bi-cloud-arrow-down-fill"></i>
                       </div>
                       <div class="menu-title">المواد الدراسية</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.subject.index') }}"><i class="bi bi-circle"></i>جميع المواد الدراسية
                           </a>
                       </li>

                   </ul>
               </li>

               <li>
                   <a class="has-arrow" href="javascript:;">
                       <div class="parent-icon"><i class="bi bi-file-earmark-break-fill"></i>
                       </div>
                       <div class="menu-title">محاضرات المواد</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.lecture.index') }}"><i class="bi bi-circle"></i>جميع المحاضرات </a>
                       </li>

                   </ul>
               </li>


               @else



               <li class="menu-label">أدوات المعلمين </li>
               <li>
                   <a href="javascript:;" class="has-arrow">
                       <div class="parent-icon"><i class="bi bi-droplet-fill"></i>
                       </div>
                       <div class="menu-title">المستويات</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.grade.index') }}"><i class="bi bi-circle"></i>جميع المستويات </a>
                       </li>

                   </ul>
               </li>



                <li>
                   <a href="javascript:;" class="has-arrow">
                       <div class="parent-icon"><i class="bi bi-droplet-fill"></i>
                       </div>
                       <div class="menu-title">المحاضرات</div>
                   </a>
                   <ul>
                       <li> <a href="{{ route('dash.teacher.lecture.index') }}"><i class="bi bi-circle"></i>جميع المحاضرات </a>
                       </li>

                   </ul>
               </li>
               
           @endif







       </ul>
       <!--end navigation-->
   </aside>
