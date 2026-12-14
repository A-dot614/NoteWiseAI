@extends('errors.layout')

@section('title', 'Server error')
@section('code', '500')
@section('heading', 'Something went wrong on our side')
@section('message', 'An unexpected error stopped that request. Your notes were not changed &mdash; try again in a moment.')
