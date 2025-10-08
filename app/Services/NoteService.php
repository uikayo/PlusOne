<?php

namespace App\Services;

use App\Models\Note;
use Illuminate\Support\Facades\Auth;

class NoteService
{
    public function createNote(array $data)
    {
        $noteData = [
            'title' => $data['title'],
            'content' => $data['content'],
            'user_id' => Auth::id(),
        ];

        if (isset($data['group_id'])) {
            $noteData['group_id'] = $data['group_id'];
        }

        return Note::create($noteData);
    }

    public function updateNote(Note $note, array $data)
    {
        $updateData = [
            'title' => $data['title'],
            'content' => $data['content'],
            'last_edited_by' => Auth::id()
        ];

        if (isset($data['group_id'])) {
            $updateData['group_id'] = $data['group_id'];
        }

        $note->update($updateData);
        return $note;
    }

    public function getUserNotes($userId, $groupId = null)
    {
        $query = Note::where('user_id', $userId)->with('group');

        if ($groupId) {
            $query->where('group_id', $groupId);
        }

        return $query->latest()->get();
    }

    public function getGroupNotes($groupId)
    {
        return Note::where('group_id', $groupId)
            ->with(['user', 'group'])
            ->latest()
            ->get();
    }

    public function calculateWordCount($content)
    {
        return str_word_count(strip_tags($content));
    }

    public function shouldAwardStreak($oldContent, $newContent, $isNew = false)
    {
        if ($isNew) {
            return $this->calculateWordCount($newContent) >= 1;
        }

        $oldWordCount = $this->calculateWordCount($oldContent);
        $newWordCount = $this->calculateWordCount($newContent);
        
        return ($newWordCount - $oldWordCount) >= 5; // Minimal 5 kata baru untuk streak
    }
}