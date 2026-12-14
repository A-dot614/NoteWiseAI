@extends('errors.layout')

@section('title', 'Too many requests')
@section('code', '429')
@section('heading', 'Slow down for a moment')
@section('message', 'You have sent too many requests in a short time. Wait a few seconds, then summarize again.')
