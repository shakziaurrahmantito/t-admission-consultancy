@extends('frontend.layout.app')
@section("title", "User Registration")
@section("container")
<section class="sk-job-market-form">
    <div class="container">
        <div class="sk-form shadow p-5 text-center m-auto d-table">
            <form action="">
                <div class="head mb-5">
                    <h3 class="title font-weight-bold fs-3">Create New Account</h3>
                    <p class="text-secondary">If you don't have an account with us, please sign up.</p>
                </div>
                <div class="body">
                    <input type="email" class="form-control mb-3" placeholder="Enter Email">
                    <input type="password" class="form-control mb-3" placeholder="Enter Password">
                    <input type="password" class="form-control mb-3" placeholder="Confirm Password">
                </div>
                <div class="foot mt-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                        <label class="form-check-label text-secondary" for="flexCheckDefault">
                          By Register You Confirm That You <a href="#" class="sk-active-color-hover font-weight-bold">Accept Terms & Conditions</a> and <a href="#" class="sk-active-color-hover font-weight-bold">Privacy Policy</a></span>
                        </label>
                    </div>
                    <div class="choose-account mt-4 pb-3">
                        <button type="submit" class="btn btn-sm font-weight-bold sk-action-btn px-3 py-2 fs-6 me-2">Job Seeker</button>
                        <button type="submit" class="btn btn-sm font-weight-bold sk-action-btn px-3 py-2 fs-6 ms-2">Employer</button>
                    </div>
                    <button type="submit" class="btn btn-sm font-weight-bold sk-action-btn px-3 py-2 fs-6 mt-5">Signup</button>
                </div>
            </form>
            <p class="mt-4 text-secondary">Already have an account? <a href="#" class="sk-active-color-hover font-weight-bold">Log In!</a></p>
        </div>
    </div>
</section>
@include('frontend.inc.subscribe')
@endsection