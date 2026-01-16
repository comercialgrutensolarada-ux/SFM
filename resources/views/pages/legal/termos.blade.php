<x-app-layout>
    <main class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-8">Termos e Condições de Uso</h1>

            <div class="bg-white rounded-lg shadow p-8 prose prose-lg max-w-none">
                <h2>1. Aceitação dos Termos</h2>
                <p>Ao acessar e utilizar este website, você aceita estar vinculado por estes termos e condições de uso. Se você não concorda com qualquer parte destes termos, por favor, não utilize este website.</p>

                <h2>2. Uso Licenciado</h2>
                <p>É concedida a você uma licença limitada, não exclusiva e revogável para acessar e usar este website para fins pessoais e comerciais legítimos. Você não pode modificar, copiar, distribuir, transmitir, exibir, executar ou reproduzir qualquer conteúdo sem permissão prévia escrita.</p>

                <h2>3. Propriedade Intelectual</h2>
                <p>Todo o conteúdo neste website, incluindo textos, gráficos, logos, imagens e software, é propriedade de Santos Facility Management UG ou de seus fornecedores de conteúdo e está protegido por leis de direitos autorais internacionais.</p>

                <h2>4. Limitação de Responsabilidade</h2>
                <p>Santos Facility Management não será responsável por qualquer dano direto, indireto, incidental, especial ou consequente resultante do uso ou da incapacidade de usar este website ou seus serviços, mesmo que tenha sido avisada da possibilidade de tal dano.</p>

                <h2>5. Links Externos</h2>
                <p>Este website pode conter links para outros websites. Santos Facility Management não é responsável pelo conteúdo, precisão ou práticas de qualquer website externo. O uso de qualquer website externo está sujeito aos seus próprios termos e condições.</p>

                <h2>6. Modificações dos Termos</h2>
                <p>Santos Facility Management reserva o direito de modificar estes termos e condições a qualquer momento. As modificações entrarão em vigor imediatamente após serem postadas no website. Seu uso continuado do website após tais modificações constitui sua aceitação dos novos termos.</p>

                <h2>7. Lei Aplicável</h2>
                <p>Estes termos e condições são regidos pelas leis da Alemanha. Qualquer disputa será resolvida nos tribunais competentes da Alemanha.</p>

                <h2>8. Contato</h2>
                <p>Se você tiver dúvidas sobre estes termos, por favor, entre em contato conosco através de nosso formulário de contacto ou por e-mail.</p>

                <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm text-gray-600">Última atualização: {{ now()->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-blue-600 hover:underline font-medium">← Voltar à Homepage</a>
            </div>
        </div>
    </main>
</x-app-layout>