import './bootstrap';
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css'; // Import CSS

const notyf = new Notyf();

// Example usage
notyf.success('Success message');
notyf.error('Error message');
