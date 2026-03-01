@extends('frontend.layout.app')
@section("title", "User Login")
@section("container")
<section class="sk-job-market-form">
                <div class="container">
                    <div class="sk-form shadow p-5 text-center m-auto d-table">
                        <form action="{{route('admin.logging')}}" method="post">
                            @csrf
                            <div class="head mb-5">
                                <h3 class="title font-weight-bold fs-3">Quick Logn</h3>
                                <p class="text-secondary">If you have an account with us. please login.</p>
                            </div>

                            <div class="body">
                                <input type="email" class="form-control mb-3" placeholder="Enter Email" name="email">
                                @error('email')
                                    <small id="erremail" class="form-text" style="color: red; text-align: left;display: block;margin-block: 10px">{{$message}}</small>
                                @enderror

                                <input type="password" class="form-control mb-3" placeholder="Enter Password" name="password">
                                @error('password')
                                  <small id="erremail" class="form-text" style="color: red; text-align: left;display: block;margin-block: 5px">{{$message}}</small>
                                @enderror
                            </div>

                            <div class="foot mt-5">

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" name="remember">
                                    <label class="form-check-label text-secondary d-flex justify-content-between" for="flexCheckDefault">
                                      <span>Remember me</span><a href="#" class="sk-active-color-hover">Forget Password?</a>
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-sm font-weight-bold sk-action-btn px-3 py-2 fs-6 mt-5">Login</button>
                            </div>
                        </form>
                        <p class="mt-4 text-secondary">Don't have an account? <a href="#" class="sk-active-color-hover font-weight-bold">Sign Up!</a></p>
                    </div>
                </div>
            </section>
@include('frontend.inc.subscribe')
@endsection