<?php

namespace App\Http\Controllers;

use App\Models\bikeroutes;
use Illuminate\Http\Request;

class BikeroutesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $routes = [
            [
            "RouteName" => "Scenic River Ride",
            "Distance" => "25 miles",
            "RouteLink" => "https://example.com/scenic-river-ride"

        ],
        [
            "RouteName" => "Mountain Challenge",
            "Distance" => "40 miles",
            "RouteLink" => "https://example.com/mountain-challenge"

        ],
        [
            "RouteName" => "City Explorer",
            "Distance" => "15 miles",
            "RouteLink" => "https://example.com/city-explorer"
        ]
    ];
        return view("bikeroutes", ["routes"=> $routes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(bikeroutes $bikeroutes)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(bikeroutes $bikeroutes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, bikeroutes $bikeroutes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(bikeroutes $bikeroutes)
    {
        //
    }
}
