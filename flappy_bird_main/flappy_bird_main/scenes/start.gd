# game_start.gd
extends Control

# Connect your "Game Start" button's "pressed" signal to this function.
func _on_game_start_pressed():
	# Make sure this path is correct!
	get_tree().change_scene_to_file("res://scenes/main.tscn")
