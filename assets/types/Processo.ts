type Classe = {
    descricao: string
}

type Parte = {
    nome: string
}

type Situacao = {
    descricao: string
    badge: string
}

type MovimentacaoTipo = {
    descricao: string
}

type Movimentacao = {
    descricao: string
    tipo: MovimentacaoTipo
    dataMovimentacao: string
}

export type Processo = {
    numero: string
    classe: Classe
    partes: Parte[]
    situacao: Situacao
    dataDistribuicao: string
    movimentacoes: Movimentacao[]
}
