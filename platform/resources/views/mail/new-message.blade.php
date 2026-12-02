Novo pedido recebido no site AMIS.

Nome: {{ $mensagem->name }}
E-mail: {{ $mensagem->email }}
Empresa: {{ $mensagem->empresa ?: 'Não indicada' }}
Assunto: {{ $mensagem->subject }}

Mensagem:
{{ $mensagem->message }}

Consulte o painel administrativo para acompanhar o pedido.
