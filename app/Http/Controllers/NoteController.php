<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Group;
use App\Services\StreakService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NoteController extends Controller
{
    protected $streakService;

    public function __construct(StreakService $streakService)
    {
        $this->streakService = $streakService;
    }

    public function index()
    {
        $notes = Note::where('user_id', Auth::id())
            ->with('group')
            ->latest()
            ->get();
            
        return view('notes.index', compact('notes'));
    }

    public function create(Request $request)
    {
        $group = null;
        if ($request->group_id) {
            $group = Group::findOrFail($request->group_id);
            
            if (!$group->users()->where('user_id', Auth::id())->exists()) {
                abort(403, 'You do not have access to this group.');
            }
        }
        
        $groups = Auth::user()->groups;
        return view('notes.create', compact('group', 'groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:1',
            'group_id' => 'nullable|exists:groups,id'
        ]);

        $noteData = [
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::id(),
        ];

        if ($request->group_id) {
            $group = Group::findOrFail($request->group_id);
            if (!$group->users()->where('user_id', Auth::id())->exists()) {
                return redirect()->route('notes.index')
                    ->with('error', 'You do not have access to this group.');
            }
            $noteData['group_id'] = $request->group_id;
        }

        $note = Note::create($noteData);

    
        $wordCount = str_word_count($request->content);
        if ($wordCount >= 1) {
            try {
                $this->streakService->addStreak(
                    Auth::id(),
                    'note',
                    'Created note: ' . $request->title . ' (' . $wordCount . ' words)',
                    $request->group_id
                );
                
                $message = 'Note created successfully! +1 Streak! (' . $wordCount . ' words)';
            } catch (\Exception $e) {
                Log::error('Failed to add streak for note creation: ' . $e->getMessage());
                $message = 'Note created successfully!';
            }
        } else {
            $message = 'Note created successfully!';
        }

        return redirect()->route('notes.index')->with('success', $message);
    }

    public function show(Note $note)
    {
        
        if ($note->user_id !== Auth::id()) {
            if (!$note->group || !$note->group->users()->where('user_id', Auth::id())->exists()) {
                abort(403, 'You do not have access to this note.');
            }
        }
        
        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
       
        if ($note->user_id !== Auth::id()) {
            abort(403, 'You can only edit your own notes.');
        }
        
        $groups = Auth::user()->groups;
        return view('notes.edit', compact('note', 'groups'));
    }

    public function update(Request $request, Note $note)
    {
    
        if ($note->user_id !== Auth::id()) {
            abort(403, 'You can only edit your own notes.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:1',
            'group_id' => 'nullable|exists:groups,id'
        ]);

    
        $oldContent = $note->content ?? '';
        $newContent = $request->content ?? '';
        
        $oldWordCount = str_word_count($oldContent);
        $newWordCount = str_word_count($newContent);
        $wordDifference = $newWordCount - $oldWordCount;
        
      
        Log::info('Note Update Debug', [
            'note_id' => $note->id,
            'user_id' => Auth::id(),
            'old_word_count' => $oldWordCount,
            'new_word_count' => $newWordCount,
            'word_difference' => $wordDifference,
            'old_content_length' => strlen($oldContent),
            'new_content_length' => strlen($newContent)
        ]);

        
        $note->update([
            'title' => $request->title,
            'content' => $request->content,
            'group_id' => $request->group_id,
            'last_edited_by' => Auth::id()
        ]);

        $message = 'Note updated successfully!';

     
        if ($wordDifference >= 3) {
            try {
                $this->streakService->addStreak(
                    Auth::id(),
                    'note',
                    'Updated note: ' . $request->title . ' (+' . $wordDifference . ' words)',
                    $request->group_id
                );
                
                $message = 'Note updated successfully! +1 Streak! (Added ' . $wordDifference . ' words)';
                
                Log::info('Streak added for note update', [
                    'user_id' => Auth::id(),
                    'note_id' => $note->id,
                    'word_difference' => $wordDifference
                ]);
                
            } catch (\Exception $e) {
                Log::error('Failed to add streak for note update: ' . $e->getMessage());
                $message = 'Note updated successfully! (Streak update failed)';
            }
        } else if ($wordDifference > 0) {
          
            $message = 'Note updated successfully! (Need +' . (3 - $wordDifference) . ' more words for streak)';
        } else if ($wordDifference < 0) {
          
            $message = 'Note updated successfully! (Words reduced by ' . abs($wordDifference) . ')';
        }

        return redirect()->route('notes.show', $note)->with('success', $message);
    }

    public function destroy(Note $note)
    {
    
        if ($note->user_id !== Auth::id()) {
            abort(403, 'You can only delete your own notes.');
        }

        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Note deleted successfully!');
    }
}