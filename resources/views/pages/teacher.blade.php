<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Teacher;

new class extends Component {
    #[Computed]
    public function teachers()
    {
        return Teacher::query()->select('teacher_id', 'name', 'program_id')->with('program')->get();
    }
};
?>

<div>
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Instructors</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="index.html">Home</a></li>
                    <li class="current">Instructors</li>
                </ol>
            </nav>
        </div>
    </div>

    <section id="instructors" class="instructors section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            @foreach ($this->teachers as $teacher)
                <div class="row gy-4">
                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="instructor-card">
                            <div class="instructor-image">
                                <img src="assets/img/education/teacher-2.webp" class="img-fluid" alt="">
                                <div class="overlay-content">
                                    <div class="rating-stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                        <span>4.8</span>
                                    </div>
                                    <div class="course-count">
                                        <i class="bi bi-play-circle"></i>
                                        <span>18 Courses</span>
                                    </div>
                                </div>
                            </div>
                            <div class="instructor-info">
                                <h5>{{ $teacher->name }}</h5>
                                <p class="specialty>
                                <p class="specialty">
                                    {{ $teacher->program->name }}</p>
                                <p class="description">Nulla facilisi morbi tempus iaculis urna id volutpat lacus
                                    laoreet
                                    non curabitur gravida.</p>
                                <div class="stats-grid">
                                    <div class="stat">
                                        <span class="number">2.1k</span>
                                        <span class="label">Students</span>
                                    </div>
                                    <div class="stat">
                                        <span class="number">4.8</span>
                                        <span class="label">Rating</span>
                                    </div>
                                </div>
                                <div class="action-buttons">
                                    <a href="#" class="btn-view">View Profile</a>
                                    <div class="social-links">
                                        <a href="#"><i class="bi bi-linkedin"></i></a>
                                        <a href="#"><i class="bi bi-twitter"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            @endforeach
        </div>
</div>
</section>
</div>
