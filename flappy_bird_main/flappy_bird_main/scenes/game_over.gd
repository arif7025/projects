extends CanvasLayer

signal restart

# Make sure your restart button's "pressed" signal is connected to this function.
func _on_restart_button_pressed():
	restart.emit()
