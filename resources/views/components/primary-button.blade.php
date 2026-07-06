<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-teal-500 text-white text-sm font-medium rounded-xl hover:from-indigo-600 hover:to-teal-600 shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200']) }}>
    {{ $slot }}
</button>
