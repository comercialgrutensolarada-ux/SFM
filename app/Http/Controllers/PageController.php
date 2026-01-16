<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Project;
use App\Models\ContactSubmission;
use App\Models\QuoteRequest;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $featured_projects = Project::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('order')
            ->limit(3)
            ->get();

        return view('pages.home', [
            'featured_projects' => $featured_projects,
        ]);
    }

    public function about(): View
    {
        return view('pages.sobre');
    }

    public function services(): View
    {
        // CHANGE: Added services query to pass to view
        $services = Service::where('is_active', true)->orderBy('order')->get();
        return view('pages.servicos', ['services' => $services]);
    }

    public function projects(): View
    {
        $projects = Project::where('is_active', true)
            ->orderBy('order')
            ->paginate(9);

        return view('pages.projetos', [
            'projects' => $projects,
        ]);
    }

    public function project(Project $project): View
    {
        if (!$project->is_active) {
            abort(404);
        }

        return view('pages.projeto-detalhe', [
            'project' => $project,
        ]);
    }

    public function contact(): View
    {
        return view('pages.contato');
    }

    public function quote(): View
    {
        return view('pages.orcamento');
    }

    public function impressum(): View
    {
        return view('pages.legal.impressum');
    }

    public function datenschutz(): View
    {
        return view('pages.legal.datenschutz');
    }

    public function cookies(): View
    {
        return view('pages.legal.cookies');
    }

    // Admin routes
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'contacts' => ContactSubmission::count(),
            'quotes' => QuoteRequest::count(),
            'projects' => Project::count(),
            'services' => Service::count(),
        ]);
    }

    public function adminServices(): View
    {
        $services = Service::orderBy('order')->paginate(10);
        return view('admin.services.index', ['services' => $services]);
    }

    public function adminProjects(): View
    {
        $projects = Project::with('service')->orderBy('order')->paginate(10);
        return view('admin.projects.index', ['projects' => $projects]);
    }

    public function adminContacts(): View
    {
        $contacts = ContactSubmission::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.contacts.index', ['contacts' => $contacts]);
    }

    public function adminQuotes(): View
    {
        $quotes = QuoteRequest::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.quotes.index', ['quotes' => $quotes]);
    }
}
