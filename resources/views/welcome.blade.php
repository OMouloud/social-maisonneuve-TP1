@extends('layouts.app')
@section('title', 'Welcome')
@section('content')
    <div class="container">
        <div class="left-sidebar">
            <div class="imp-links">
                <a href="#"><img src="{{ asset('assets/images/friends.png') }}" />Friends</a>
                <div class="imp-links-items">
                    @foreach ($students as $student)
                        <div class="items">
                            <h5 class="item">
                                <a class="item__link" href="{{ route('welcome', ['student' => $student->id]) }}">
                                    <img style="border-radius: 50px"
                                        src="https://i.pravatar.cc/300?img={{ $student->id }}">
                                    {{ $student->name }}
                                </a>
                            </h5>
                        </div>
                    @endforeach

                </div>
                <a href="#">See More</a>
            </div>

            <div class="shortcut-links">
                <p>Your Shortcuts</p>
                <div style="margin-bottom: 100px">
                    TODO
                </div>
                <div style="display: flex; gap:20px; justify-content:space-around">
                    <a href="{{ route('student.edit', $selectedStudent->id) }}"
                        style="background-color: blue;margin-bottom:10px;color: white; width:100px ; display:inline-block; text-decoration:none; padding:8px; text-align:center; border-radius:5px">Edit</a>
                    <form action="{{ route('student.destroy', $selectedStudent->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this student?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn" style="background-color:red; width:100px; display:block;">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

        </div>
        <div class="main-content">


            @if ($selectedStudent)
                <div class="fb-cover-wrapper position-relative">

                    <img src="https://picsum.photos/1200/400" class="w-100 fb-cover-img">
                    <div class="fb-avatar">
                        <img src="https://i.pravatar.cc/300?img={{ $selectedStudent->id }}">
                    </div>

                </div>
                <div class="fb-profile-container">
                    <div class="profil">

                        <div>
                            <h2 class="fw-bold mb-1">{{ $selectedStudent->name }}</h2>
                            <span class="text-muted">Student Profile</span>
                        </div>

                        <div class="d-flex gap-2 mt-2 mt-md-0">
                            <button class="btn fb-btn-primary">
                                + Add Friend
                            </button>

                            <button class="btn fb-btn-light">
                                Message
                            </button>
                        </div>

                    </div>
                    <ul class="nav nav-tabs fb-nav mt-4 nav-detail">
                        <li class="nav-item">
                            <a class="nav-link active">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link">Posts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link">Friends</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link">Photos</a>
                        </li>
                    </ul>

                </div>
                <div class="card fb-about-card mt-4">
                    <div class="card-body">


                        <div class="fb-info-item">
                            <span class="fb-icon"><i class="fa-solid fa-location-dot"></i></span>
                            <span><strong>Address:</strong> {{ $selectedStudent->address }}</span>
                        </div>

                        <div class="fb-info-item">
                            <span class="fb-icon"><i class="fa-solid fa-phone"></i></span>
                            <span><strong>Phone:</strong> {{ $selectedStudent->phone }}</span>
                        </div>

                        <div class="fb-info-item">
                            <span class="fb-icon"><i class="fa-solid fa-at"></i></span>
                            <span><strong>Email:</strong> {{ $selectedStudent->email }}</span>
                        </div>
                        <div class="fb-info-item">
                            <span class="fb-icon"><i class="fa-solid fa-city"></i></span>
                            <span><strong>City:</strong> {{ $selectedStudent->town->name ?? 'Unknown' }}</span>
                        </div>

                    </div>
                </div>
            @else
                <div class="text-center mt-5 text-muted">
                    <h4>Select a student to view profile</h4>
                </div>
            @endif

        </div>
        <div class="right-sidebar">
            <div class="sidebar-title">
                <h4>Events</h4>

                <a href="#">See All</a>
            </div>

            <div class="event">

            </div>
            <div>
                TODO
            </div>
            <div class="event">
                <div class="left-event">

                </div>
                <div class="right-event">

                </div>
            </div>

            <div class="sidebar-title">
                <h4>Advertisement</h4>
                <a href="#">Close</a>
            </div>
            <div>
                TODO
            </div>
            <div class="sidebar-title" style="margin-top: 25px">
                <h4>Conversation</h4>
                <a href="#">Hide Chat</a>
            </div>
            <div>
                TODO
            </div>

            <div class="online-list">

            </div>

        </div>
    </div>
@endsection
