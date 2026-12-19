<?php

use Livewire\Component;
use App\Models\Program;
use App\Models\Teacher;
use Livewire\Attributes\Computed;

new class extends Component {
    public $duration = 'Fulan 6';

    #[Computed]
    public function programs()
    {
        return Program::query()
            ->select('id', 'name')
            ->with('teachers:id,name,program_id')
            ->get();
    }
};
?>

<div>
    <section id="featured-courses" class="featured-courses section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Programa</h2>
            <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">
                @foreach ($this->programs as $program)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="assets/img/education/students-9.webp" alt="Course" class="img-fluid">
                                <div class="badge featured">Featured</div>
                                <div class="price-badge">$149</div>
                            </div>
                            <div class="course-content">
                                <div class="course-meta">
                                    <span class="level">Beginner</span>
                                    <span class="duration">{{ $this->duration }}</span>
                                </div>
                                <h3><a href="#">{{ $program->name }}</a></h3>
                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua enim ad minim veniam.</p>

                                {{-- teachers --}}

                                <div class="instructor">
                                    <img src="{{ asset('assets/img/person/person-f-3.webp') }}" alt="Instructor"
                                        class="instructor-img">

                                    <div class="instructor-info">
                                        @forelse ($program->teachers as $teacher)
                                            <h6>{{ $teacher->name }}</h6>
                                        @empty
                                            <h6>Belum ada instrutor</h6>
                                        @endforelse

                                        <span>Formador</span>
                                    </div>
                                </div>
                                <div class="course-stats">
                                    <div class="rating">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                        <span>(4.5)</span>
                                    </div>
                                    <div class="students">
                                        <i class="bi bi-people-fill"></i>
                                        <span>342 students</span>
                                    </div>
                                </div>
                                <a href="enroll.html" class="btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div><!-- End Course Item -->
                @endforeach

                <!-- End Course Item -->
            </div>

            <div class="more-courses text-center" data-aos="fade-up" data-aos-delay="500">
                <a href="courses.html" class="btn-more">View All Courses</a>
            </div>

        </div>

    </section>
</div>
